<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Bill / receipt emailed to the shopper after a successful order. */
class OrderBill extends Mailable
{
    use Queueable, SerializesModels;

    /** @param  string|null  $billUrl  Signed link to the printable bill. */
    public function __construct(public Order $order, public ?string $billUrl = null) {}

    public function build(): static
    {
        $order   = $this->order;
        $lines   = $order->lines();
        $subtotal = array_sum(array_map(fn ($l) => (float) $l['price'] * (int) $l['qty'], $lines));
        $shipping = (float) ($order->items['uplift_ship'] ?? 0);

        return $this
            ->subject('Your Sringaar bill — order ' . $order->order_reference)
            ->view('emails.order-bill', [
                'order'         => $order,
                'lines'         => $lines,
                'subtotal'      => $subtotal,
                'shipping'      => $shipping,
                'upliftPct'     => $order->items['uplift_pct'] ?? null,
                'upliftAmount'  => (float) $order->amount - $shipping - $subtotal,
                'billUrl'       => $this->billUrl,
                'invoice'       => [
                    'legal_name' => \App\Models\Setting::invoiceLegalName(),
                    'gstin'      => \App\Models\Setting::invoiceGstin(),
                    'note'       => \App\Models\Setting::invoiceNote(),
                ],
            ]);
    }
}
