<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="margin:0;padding:0;background:#f4efe6;font-family:Georgia,'Times New Roman',serif;color:#241d16;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4efe6;padding:24px 12px;">
<tr><td align="center">
  <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#fffdf8;border:1px solid #e6dcc8;border-radius:8px;overflow:hidden;">

    <tr><td style="background:#14100d;padding:22px 28px;text-align:center;">
      <div style="font-size:22px;letter-spacing:4px;color:#d9b45a;font-family:Georgia,serif;">{{ strtoupper(App\Models\Setting::text('site_author')) }} <span style="font-size:12px;letter-spacing:2px;color:#9c8f7a;">ADMIN</span></div>
    </td></tr>

    <tr><td style="padding:28px;">
      <div style="display:inline-block;font-size:11px;letter-spacing:2px;background:#1f7a3d;color:#eaf7ee;border:1px solid #17602f;border-radius:3px;padding:4px 10px;text-transform:uppercase;">New order</div>

      <h1 style="font-size:22px;margin:18px 0 6px;font-weight:normal;">{{ $order->customer_name }} just ordered ₹{{ number_format((float) $order->amount, 0) }}</h1>
      <p style="margin:0 0 4px;font-size:14px;color:#5b5145;">
        Order <b>{{ $order->order_reference }}</b> · {{ $order->created_at?->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A') }}
      </p>

      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:20px;border:1px solid #e6dcc8;border-radius:6px;font-size:14px;">
        <tr style="background:#faf5ea;">
          <td style="padding:10px 14px;border-bottom:1px solid #eee2cc;width:110px;color:#8b8071;">Customer</td>
          <td style="padding:10px 14px;border-bottom:1px solid #eee2cc;"><b>{{ $order->customer_name }}</b></td>
        </tr>
        <tr>
          <td style="padding:10px 14px;border-bottom:1px solid #eee2cc;color:#8b8071;">Phone</td>
          <td style="padding:10px 14px;border-bottom:1px solid #eee2cc;">{{ $order->customer_phone }}</td>
        </tr>
        <tr style="background:#faf5ea;">
          <td style="padding:10px 14px;border-bottom:1px solid #eee2cc;color:#8b8071;">Email</td>
          <td style="padding:10px 14px;border-bottom:1px solid #eee2cc;">{{ $order->customer_email ?: '—' }}</td>
        </tr>
        <tr>
          <td style="padding:10px 14px;border-bottom:1px solid #eee2cc;color:#8b8071;">Address</td>
          <td style="padding:10px 14px;border-bottom:1px solid #eee2cc;">{{ $order->customer_address }}</td>
        </tr>
        <tr style="background:#faf5ea;">
          <td style="padding:10px 14px;color:#8b8071;">Payment</td>
          <td style="padding:10px 14px;">
            <b>{{ ['cod' => 'Cash on Delivery', 'upi' => 'UPI', 'card' => 'Card', 'razorpay' => 'Online payment (Razorpay)'][$order->payment_method] ?? $order->payment_method }}</b>
            · status: {{ $order->status }}
            @if($order->razorpay_payment_id)<br><span style="font-size:11px;color:#8b8071;">{{ $order->razorpay_payment_id }}</span>@endif
          </td>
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
        <tr><td style="padding:10px 12px;text-align:right;border-top:2px solid #14100d;font-size:16px;"><b>Total</b></td>
            <td style="padding:10px 12px;text-align:right;border-top:2px solid #14100d;font-size:16px;"><b>₹{{ number_format((float) $order->amount, 0) }}</b></td></tr>
      </table>

      <p style="margin-top:22px;font-size:13px;">
        <a href="{{ $ordersUrl ?? url('/admin/orders') }}" style="display:inline-block;background:#14100d;color:#e9d9b0;padding:12px 22px;border-radius:6px;text-decoration:none;letter-spacing:1.2px;font-size:13px;">OPEN ORDER IN DASHBOARD</a>
      </p>

      @if(!empty($billUrl))
      <p style="margin-top:14px;font-size:13px;">
        <a href="{{ $billUrl }}" style="color:#8a6a1f;">View &amp; print the customer bill →</a>
      </p>
      @endif
    </td></tr>

    <tr><td style="background:#14100d;padding:16px 28px;text-align:center;font-size:11px;color:#9c8f7a;">
      Sringaar store notifications · sent to {{ config('mail.from.address') }}
    </td></tr>

  </table>
</td></tr>
</table>
</body>
</html>
