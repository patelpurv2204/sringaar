<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** “New order” notification emailed to the store owner. */
class NewOrderNotification extends Mailable
{
    use Queueable, SerializesModels;

    /** @param  string|null  $billUrl  Signed link to the printable bill. */
    public function __construct(public Order $order, public ?string $billUrl = null) {}

    public function build(): static
    {
        $order    = $this->order;
        $lines    = $order->lines();
        $subtotal = array_sum(array_map(fn ($l) => (float) $l['price'] * (int) $l['qty'], $lines));
        $shipping = (float) ($order->items['uplift_ship'] ?? 0);

        return $this
            ->subject(sprintf(
                'New order %s — %s (₹%s, %s)',
                $order->order_reference,
                $order->customer_name,
                number_format($order->amount),
                $order->payment_method
            ))
            ->view('emails.new-order', [
                'order'        => $order,
                'lines'        => $lines,
                'subtotal'     => $subtotal,
                'shipping'     => $shipping,
                'upliftPct'    => $order->items['uplift_pct'] ?? null,
                'upliftAmount' => (float) $order->amount - $shipping - $subtotal,
                'billUrl'      => $this->billUrl,
                'ordersUrl'    => url('/admin/orders'),
            ]);
    }
}
