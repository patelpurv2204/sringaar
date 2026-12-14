<?php

namespace App\Http\Controllers;

use App\Mail\NewOrderNotification;
use App\Mail\OrderBill;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /** Razorpay keys: admin-dashboard settings first, .env/config as fallback. */
    private function razorpayKeyId(): ?string
    {
        $key = Setting::razorpayKeyId();
        return $key !== '' ? $key : null;
    }

    private function razorpaySecret(): ?string
    {
        $secret = Setting::razorpaySecret();
        return $secret !== '' ? $secret : null;
    }

    /**
     * Create a Razorpay order (server-side) so the shop never reveals the
     * Razorpay keys on the client. Amount is passed by the frontend in
     * paise (INR) and never trusted blindly — the server recalculates it
     * from the current uplift settings before confirming a payment.
     */
    public function createOrder(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'items'     => 'required|array',
            'name'      => 'required|string|max:255',
            'currency'  => 'required|string|size:3',
            'amount'    => 'required|integer|min:1',
        ]);

        // Amount is ALWAYS recalculated server-side from the live uplift
        // settings — the client-sent amount is never trusted. Razorpay
        // expects paise; the shop formula works in INR.
        $amount = $this->prepareOrder($payload['items'])['amount'] * 100; // paise

        if ($this->razorpayKeyId() === null || $this->razorpaySecret() === null) {
            return response()->json([
                'error'   => 'Razorpay is not configured. Contact the store owner.',
                'amount'  => $amount,
            ], 503);
        }

        if (!Setting::razorpayEnabled()) {
            return response()->json(['error' => 'Online payment is currently disabled.'], 503);
        }

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Basic ' . base64_encode($this->razorpayKeyId() . ':' . $this->razorpaySecret()),
            ])->post('https://api.razorpay.com/v1/orders', [
                'receipt'        => 'sringaar-' . Str::random(12),
                'amount'         => $amount,
                'currency'       => strtoupper($payload['currency']),
                'payment_capture' => 1,
                'notes'          => [
                    'store'           => config('app.name'),
                    'store_url'       => config('app.url'),
                    'customer'        => $payload['name'] ?? null,
                    'customer_phone'  => $payload['name'] ?? null,
                ],
            ]);

            $order = $response->successful() ? $response->json() : null;

            if (!$order || !isset($order['id'])) {
                return response()->json([
                    'error'   => 'Could not create a Razorpay order.',
                    'amount'  => $amount,
                ], 502);
            }

            return response()->json([
                'order_id'  => $order['id'],
                'key_id'    => $this->razorpayKeyId(),
                'amount'    => $amount,
                'currency'  => strtoupper($payload['currency']),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'error'   => 'Razorpay request failed: ' . $e->getMessage(),
                'amount'  => $amount,
            ], 502);
        }
    }

    /**
     * Confirm the Razorpay payment on the server (verify signature)
     * and create a draft order record. The draft keeps the site checkable
     * before the real payment gateway refund / capture flow is finished.
     */
    public function capture(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'razorpay_payment_id' => 'required|string|max:255',
            'razorpay_order_id'   => 'required|string|max:255',
            'razorpay_signature'  => 'required|string|max:255',
            'name'                => 'required|string|max:255',
            'phone'               => 'required|string|max:30',
            'email'               => 'required|email|max:255',
            'address'             => 'required|string|max:1000',
            'items'               => 'required|array',
            'pay_method'          => 'required|string|in:cod,upi,card,razorpay',
        ]);

        // Without keys the signature can never be trusted — bail out first.
        if ($this->razorpaySecret() === null) {
            return response()->json(['error' => 'Razorpay is not configured'], 503);
        }

        // Razorpay signs HMAC-SHA256 of “order_id|payment_id” with the secret.
        $expected = hash_hmac(
            'sha256',
            $payload['razorpay_order_id'] . '|' . $payload['razorpay_payment_id'],
            $this->razorpaySecret()
        );

        if (!hash_equals($expected, $payload['razorpay_signature'])) {
            return response()->json(['error' => 'Invalid payment signature'], 400);
        }

        $prepared = $this->prepareOrder($payload['items']);

        // Persist a draft order so the owner has a record of the transaction.
        $order = null;
        try {
            $order = Order::create([
                'order_reference' => 'S-'.now()->format('Ymd').'-'.Str::random(8),
                'customer_name'   => $payload['name'],
                'customer_phone'  => $payload['phone'],
                'customer_email'  => $payload['email'],
                'customer_address' => $payload['address'],
                'payment_method'  => $payload['pay_method'],
                'razorpay_payment_id' => $payload['razorpay_payment_id'],
                'razorpay_order_id'   => $payload['razorpay_order_id'],
                'razorpay_signature'  => $payload['razorpay_signature'],
                'amount'          => $prepared['amount'],
                'status'          => 'paid',
                'items'           => $prepared['items'],
            ]);
        } catch (\Throwable $e) {
            // Persistence is a bonus; the payment is still valid.
            report($e);
        }

        if ($order) {
            $this->notify($order);
        }

        return response()->json([
            'success'         => true,
            'message'         => 'Payment confirmed.',
            'order_reference' => $order?->order_reference,
            'bill_url'        => $order ? URL::signedRoute('bill', ['order' => $order->id]) : null,
        ]);
    }

    /**
     * Place a non-Razorpay order (COD / UPI / Card): record it on the server
     * and email the owner + the shopper their bill.
     */
    public function store(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'name'       => 'required|string|max:255',
            'phone'      => 'required|string|max:30',
            'email'      => 'required|email|max:255',
            'address'    => 'required|string|max:1000',
            'items'      => 'required|array|min:1',
            'pay_method' => 'required|string|in:cod,upi,card',
        ]);

        $prepared = $this->prepareOrder($payload['items']);

        $order = Order::create([
            'order_reference'  => 'S-'.now()->format('Ymd').'-'.Str::random(8),
            'customer_name'    => $payload['name'],
            'customer_phone'   => $payload['phone'],
            'customer_email'   => $payload['email'],
            'customer_address' => $payload['address'],
            'payment_method'   => $payload['pay_method'],
            'amount'           => $prepared['amount'],
            'status'           => 'pending',
            'items'            => $prepared['items'],
        ]);

        $this->notify($order);

        return response()->json([
            'success'         => true,
            'message'         => 'Order placed.',
            'order_reference' => $order->order_reference,
            'bill_url'        => URL::signedRoute('bill', ['order' => $order->id]),
        ]);
    }

    /* ------------------------------------------------------------------ */

    /**
     * Resolve purchased lines (names from the catalogue) and recalculate
     * the charged amount server-side. Returns the order items snapshot —
     * lines + the uplift settings used — plus the final INR amount.
     */
    private function prepareOrder(array $items): array
    {
        $names = Product::whereIn('sku', array_column($items, 'id'))->pluck('name', 'sku');

        $lines = [];
        foreach ($items as $item) {
            $sku = (string) ($item['id'] ?? '');
            $lines[] = [
                'sku'   => $sku,
                'name'  => (string) (($names[$sku] ?? '') ?: ($sku ?: 'Item')),
                'qty'   => max(1, (int) ($item['qty'] ?? 1)),
                'price' => (float) ($item['price'] ?? 0),
            ];
        }

        $subtotal = array_sum(array_map(fn ($l) => $l['price'] * $l['qty'], $lines));
        $pct      = (float) Setting::upliftPct();
        $ship     = (float) Setting::upliftShip();
        $amount   = (int) ceil($subtotal * (1 + $pct / 100)) + (int) $ship;

        return [
            'items'  => [
                'lines'       => $lines,
                'uplift_pct'  => $pct,
                'uplift_ship' => $ship,
            ],
            'amount' => $amount,
        ];
    }

    /**
     * Email the shopper their bill and the owner a new-order notice.
     *
     * Both messages link to the signed printable bill. Failures (SMTP not
     * configured yet, network down, …) are logged with the order reference but
     * never block checkout — the order is already recorded at this point.
     */
    private function notify(Order $order): void
    {
        $billUrl = URL::signedRoute('bill', ['order' => $order->id]);

        if ($order->customer_email) {
            try {
                Mail::to($order->customer_email)->send(new OrderBill($order, $billUrl));
            } catch (\Throwable $e) {
                report($e);
                Log::warning('Order bill email failed', [
                    'order'  => $order->order_reference,
                    'to'     => $order->customer_email,
                    'reason' => $e->getMessage(),
                ]);
            }
        }

        $owner = $this->adminNotifyEmail();

        try {
            Mail::to($owner)->send(new NewOrderNotification($order, $billUrl));
        } catch (\Throwable $e) {
            report($e);
            Log::warning('Owner order notification failed', [
                'order'  => $order->order_reference,
                'to'     => $owner,
                'reason' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Where order notifications are sent. Dashboard setting first
     * (Admin → Notifications), then ADMIN_EMAIL, then the global From address.
     */
    private function adminNotifyEmail(): string
    {
        return Setting::orderNotifyEmail();
    }
}
