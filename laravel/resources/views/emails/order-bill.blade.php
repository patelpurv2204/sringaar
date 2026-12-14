<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="margin:0;padding:0;background:#f4efe6;font-family:Georgia,'Times New Roman',serif;color:#241d16;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4efe6;padding:24px 12px;">
<tr><td align="center">
  <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#fffdf8;border:1px solid #e6dcc8;border-radius:8px;overflow:hidden;">

    <tr><td style="background:#14100d;padding:22px 28px;text-align:center;">
      <div style="font-size:22px;letter-spacing:4px;color:#d9b45a;font-family:Georgia,serif;">{{ strtoupper(App\Models\Setting::text('site_author')) }}</div>
      <div style="font-size:11px;letter-spacing:2px;color:#9c8f7a;margin-top:4px;">{{ App\Models\Setting::text('brand_tagline') }}</div>
    </td></tr>

    <tr><td style="padding:28px;">
      <div style="display:inline-block;font-size:11px;letter-spacing:2px;background:#f6eddb;color:#8a6a1f;border:1px solid #e3d3ad;border-radius:3px;padding:4px 10px;text-transform:uppercase;">Bill &amp; order confirmation</div>

      <h1 style="font-size:22px;margin:18px 0 6px;font-weight:normal;">Thank you, {{ $order->customer_name }}!</h1>
      <p style="margin:0 0 4px;font-size:14px;color:#5b5145;">Your Sringaar order is confirmed. Here is your bill — keep it for your records.</p>

      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:20px;border:1px solid #e6dcc8;border-radius:6px;">
        <tr>
          <td style="padding:12px 14px;border-bottom:1px solid #eee2cc;font-size:13px;"><span style="color:#8b8071;">Order reference</span><br><b>{{ $order->order_reference }}</b></td>
          <td style="padding:12px 14px;border-bottom:1px solid #eee2cc;font-size:13px;"><span style="color:#8b8071;">Placed on</span><br><b>{{ $order->created_at?->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A') }}</b></td>
        </tr>
      </table>

      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:20px;border-collapse:collapse;font-size:14px;">
        <tr style="background:#14100d;color:#e9d9b0;text-align:left;">
          <th style="padding:9px 12px;text-align:left;font-weight:normal;letter-spacing:1px;font-size:11px;text-transform:uppercase;">Item</th>
          <th style="padding:9px 8px;text-align:center;font-weight:normal;letter-spacing:1px;font-size:11px;text-transform:uppercase;">Qty</th>
          <th style="padding:9px 12px;text-align:right;font-weight:normal;letter-spacing:1px;font-size:11px;text-transform:uppercase;">Price</th>
          <th style="padding:9px 12px;text-align:right;font-weight:normal;letter-spacing:1px;font-size:11px;text-transform:uppercase;">Total</th>
        </tr>
        @foreach($lines as $line)
        <tr>
          <td style="padding:10px 12px;border-bottom:1px solid #eee2cc;">{{ $line['name'] ?? 'Item' }}<br><span style="font-size:11px;color:#8b8071;">SKU: {{ $line['sku'] ?? '—' }}</span></td>
          <td style="padding:10px 8px;border-bottom:1px solid #eee2cc;text-align:center;">{{ (int) ($line['qty'] ?? 1) }}</td>
          <td style="padding:10px 12px;border-bottom:1px solid #eee2cc;text-align:right;">₹{{ number_format((float) ($line['price'] ?? 0), 0) }}</td>
          <td style="padding:10px 12px;border-bottom:1px solid #eee2cc;text-align:right;">₹{{ number_format((float) ($line['price'] ?? 0) * (int) ($line['qty'] ?? 1), 0) }}</td>
        </tr>
        @endforeach
      </table>

      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:14px;font-size:14px;">
        <tr><td style="padding:4px 12px;text-align:right;color:#5b5145;">Subtotal</td>
            <td style="padding:4px 12px;text-align:right;width:110px;">₹{{ number_format($subtotal, 0) }}</td></tr>
        @if($upliftAmount > 0.005)
        <tr><td style="padding:4px 12px;text-align:right;color:#5b5145;">Delivery pricing{{ $upliftPct !== null ? ' (' . $upliftPct . '%)' : '' }}</td>
            <td style="padding:4px 12px;text-align:right;">₹{{ number_format($upliftAmount, 0) }}</td></tr>
        @endif
        <tr><td style="padding:4px 12px;text-align:right;color:#5b5145;">Shipping</td>
            <td style="padding:4px 12px;text-align:right;">₹{{ number_format($shipping, 0) }}</td></tr>
        <tr><td style="padding:10px 12px;text-align:right;border-top:2px solid #14100d;font-size:16px;"><b>Total paid</b></td>
            <td style="padding:10px 12px;text-align:right;border-top:2px solid #14100d;font-size:16px;"><b>₹{{ number_format((float) $order->amount, 0) }}</b></td></tr>
      </table>

      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:22px;background:#faf5ea;border:1px solid #e6dcc8;border-radius:6px;font-size:13px;">
        <tr>
          <td style="padding:12px 14px;border-right:1px solid #e6dcc8;">
            <span style="color:#8b8071;">Payment</span><br>
            <b>{{ ['cod' => 'Cash on Delivery', 'upi' => 'UPI', 'card' => 'Card', 'razorpay' => 'Online payment (Razorpay)'][$order->payment_method] ?? $order->payment_method }}</b>
            @if($order->razorpay_payment_id)<br><span style="color:#8b8071;font-size:11px;">{{ $order->razorpay_payment_id }}</span>@endif
          </td>
          <td style="padding:12px 14px;">
            <span style="color:#8b8071;">Ships to</span><br>
            {{ $order->customer_name }}<br>
            {{ $order->customer_phone }}<br>
            {{ $order->customer_address }}
          </td>
        </tr>
      </table>

      <p style="margin-top:22px;font-size:13px;color:#5b5145;">We&rsquo;ll call you to confirm delivery. Questions? Just reply to this email.</p>

      @if(!empty($billUrl))
      <p style="margin-top:20px;">
        <a href="{{ $billUrl }}" style="display:inline-block;background:#14100d;color:#e9d9b0;padding:13px 24px;border-radius:6px;text-decoration:none;letter-spacing:1.4px;font-size:13px;">VIEW &amp; PRINT YOUR BILL</a>
      </p>
      <p style="margin-top:8px;font-size:12px;color:#8b8071;">Opens a printable copy of this invoice — use your browser&rsquo;s Print → Save as PDF.</p>
      @endif

      @if(!empty($invoice['gstin']) || !empty($invoice['legal_name']))
      <p style="margin-top:18px;font-size:12px;color:#8b8071;border-top:1px solid #eee2cc;padding-top:14px;">
        @if(!empty($invoice['legal_name']))<b>{{ $invoice['legal_name'] }}</b><br>@endif
        @if(!empty($invoice['gstin']))GSTIN: {{ $invoice['gstin'] }}<br>@endif
        @if(!empty($invoice['note'])){{ $invoice['note'] }}@endif
      </p>
      @endif
    </td></tr>

    <tr><td style="background:#14100d;padding:16px 28px;text-align:center;font-size:11px;color:#9c8f7a;">
      © {{ date('Y') }} Sringaar · {{ config('mail.from.address') }}
    </td></tr>

  </table>
</td></tr>
</table>
</body>
</html>
