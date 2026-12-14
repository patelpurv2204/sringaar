<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\View\View;

/**
 * Printable customer bill / invoice.
 *
 * Reached only through a signed URL — the order emails and the checkout
 * confirmation both link to URL::signedRoute('bill', ...). Signing keeps an
 * order's details off any guessable address without forcing the shopper to
 * create an account.
 */
class BillController extends Controller
{
    public function __invoke(Order $order): View
    {
        $lines    = $order->lines();
        $subtotal = array_sum(array_map(fn ($l) => (float) $l['price'] * (int) $l['qty'], $lines));
        $shipping = (float) ($order->items['uplift_ship'] ?? 0);

        return view('bill', [
            'order'        => $order,
            'lines'        => $lines,
            'subtotal'     => $subtotal,
            'shipping'     => $shipping,
            'upliftPct'    => $order->items['uplift_pct'] ?? null,
            'upliftAmount' => (float) $order->amount - $shipping - $subtotal,
            'invoice'      => [
                'legal_name' => Setting::invoiceLegalName(),
                'gstin'      => Setting::invoiceGstin(),
                'note'       => Setting::invoiceNote(),
                'email'      => (string) config('mail.from.address'),
                'phone'      => Setting::text('whatsapp_number'),
                'address'    => Setting::text('contact_address'),
            ],
        ]);
    }
}
