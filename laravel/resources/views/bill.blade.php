<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Bill {{ $order->order_reference }} — {{ $invoice['legal_name'] }}</title>
<link rel="icon" type="image/jpeg" href="{{ asset('img/logo.jpeg') }}">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  :root{ --gold:#c9a45c; --gold-l:#e8cf9a; --ink:#241d16; --mut:#6b6154; --line:#e6dcc8; --dark:#14100d; }
  *{box-sizing:border-box}
  body{margin:0;background:#f4efe6;color:var(--ink);
    font:14px/1.55 "Jost",system-ui,-apple-system,"Segoe UI",sans-serif;padding:32px 16px}
  .sheet{max-width:760px;margin:0 auto;background:#fffdf8;border:1px solid var(--line);
    border-radius:10px;overflow:hidden;box-shadow:0 12px 34px rgba(20,16,13,.08)}
  .head{background:var(--dark);color:#e9d9b0;padding:26px 34px;display:flex;
    justify-content:space-between;gap:20px;flex-wrap:wrap;align-items:flex-start}
  .brand{font-family:"Cormorant Garamond",Georgia,serif;font-size:27px;letter-spacing:5px;color:var(--gold-l)}
  .brand-sub{font-size:10.5px;letter-spacing:3px;color:#9c8f7a;margin-top:5px}
  .shop-meta{font-size:12.5px;color:#b9ab94;text-align:right;line-height:1.7}
  .shop-meta b{color:#e9d9b0;letter-spacing:.4px}
  .body{padding:30px 34px}
  .row{display:flex;justify-content:space-between;gap:26px;flex-wrap:wrap}
  .label{font-size:10.5px;letter-spacing:2.4px;text-transform:uppercase;color:var(--gold);margin-bottom:7px}
  .doc-title{font-family:"Cormorant Garamond",Georgia,serif;font-size:34px;letter-spacing:7px;color:var(--dark)}
  .chip{display:inline-block;font-size:11px;letter-spacing:1.6px;text-transform:uppercase;
    border:1px solid var(--line);background:#f6eddb;color:#8a6a1f;border-radius:4px;padding:4px 11px}
  .chip.paid{border-color:#bcdcc8;background:#eaf7ee;color:#17602f}
  .chip.due{border-color:#f0d7d7;background:#fdf0f0;color:#a34a4a}
  .facts{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:0;
    border:1px solid var(--line);border-radius:8px;overflow:hidden;margin-top:24px}
  .facts div{padding:13px 16px;border-right:1px solid var(--line);border-bottom:1px solid var(--line);font-size:13.5px}
  .facts div span{display:block;font-size:11px;color:var(--mut);letter-spacing:.6px;margin-bottom:3px}
  .facts div b{font-weight:500}
  h2.sec{font-size:11px;letter-spacing:2.6px;text-transform:uppercase;color:var(--gold);
    margin:30px 0 10px;font-weight:500}
  table{width:100%;border-collapse:collapse;font-size:14px}
  thead th{background:var(--dark);color:#e9d9b0;font-weight:400;font-size:10.5px;
    letter-spacing:1.5px;text-transform:uppercase;padding:11px 13px;text-align:left}
  thead th.r{text-align:right}
  tbody td{padding:12px 13px;border-bottom:1px solid var(--line);vertical-align:top}
  tbody td.r{text-align:right;font-variant-numeric:tabular-nums}
  .sku{display:block;font-size:11px;color:var(--mut);margin-top:3px;letter-spacing:.4px}
  .totals{width:auto;min-width:310px;margin-left:auto;margin-top:14px;font-size:14px}
  .totals td{padding:6px 12px}
  .totals td.r{text-align:right;font-variant-numeric:tabular-nums}
  .totals tr.grand td{border-top:2px solid var(--dark);padding-top:12px;font-size:18px;font-weight:600}
  .pay{display:grid;grid-template-columns:1fr 1fr;gap:0;border:1px solid var(--line);
    border-radius:8px;overflow:hidden;margin-top:26px;font-size:13.5px}
  .pay div{padding:14px 16px;border-right:1px solid var(--line)}
  .pay div:last-child{border-right:0}
  .pay span{display:block;font-size:11px;color:var(--mut);letter-spacing:.6px;margin-bottom:4px}
  .foot{background:var(--dark);color:#9c8f7a;font-size:11.5px;padding:18px 34px;text-align:center;line-height:1.7}
  .foot b{color:#e9d9b0}
  .actions{max-width:760px;margin:18px auto 0;display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap}
  .btn{display:inline-block;padding:11px 20px;border-radius:8px;text-decoration:none;
    font-size:13px;letter-spacing:.7px;border:1px solid var(--dark);background:var(--dark);color:var(--gold-l);cursor:pointer;font-family:inherit}
  .btn.ghost{background:transparent;color:var(--mut);border-color:var(--line)}
  .btn:hover{background:#231c17}
  @media print{
    body{background:#fff;padding:0}
    .sheet{border:0;border-radius:0;box-shadow:none;max-width:none}
    .actions{display:none}
    .foot{background:var(--dark);-webkit-print-color-adjust:exact;print-color-adjust:exact}
    thead th{ -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    .brand{ -webkit-print-color-adjust:exact; print-color-adjust:exact; }
  }
  @page{size:A4;margin:14mm}
</style>
</head>
<body>

<div class="sheet">
  <div class="head">
    <div>
      <div class="brand">{{ $invoice['legal_name'] }}</div>
      <div class="brand-sub">{{ App\Models\Setting::text('brand_tagline') }}</div>
    </div>
    <div class="shop-meta">
      @if($invoice['address'])<div>{{ $invoice['address'] }}</div>@endif
      @if($invoice['phone'])<div><b>Phone</b> {{ $invoice['phone'] }}</div>@endif
      @if($invoice['email'])<div><b>Email</b> {{ $invoice['email'] }}</div>@endif
      @if($invoice['gstin'])<div><b>GSTIN</b> {{ $invoice['gstin'] }}</div>@endif
    </div>
  </div>

  <div class="body">
    <div class="row">
      <div>
        <div class="label">{{ App\Models\Setting::text('bill_doc_label') }}</div>
        <div class="doc-title">{{ $invoice['gstin'] ? App\Models\Setting::text('bill_doc_title_tax') : App\Models\Setting::text('bill_doc_title') }}</div>
      </div>
      <div style="text-align:right">
        @if($order->status === 'delivered' || $order->status === 'paid')
          <span class="chip paid">{{ $order->status === 'paid' ? 'Paid' : 'Paid on delivery' }}</span>
        @else
          <span class="chip due">{{ ucfirst($order->status) }}</span>
        @endif
      </div>
    </div>

    <div class="facts">
      <div><span>Invoice no.</span><b>{{ $order->order_reference }}</b></div>
      <div><span>Issued</span><b>{{ $order->created_at?->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A') }}</b></div>
      <div><span>Payment method</span><b>{{ ['cod' => 'Cash on Delivery', 'upi' => 'UPI', 'card' => 'Card', 'razorpay' => 'Online (Razorpay)'][$order->payment_method] ?? $order->payment_method }}</b></div>
      @if($order->razorpay_payment_id)
      <div><span>Payment ID</span><b>{{ $order->razorpay_payment_id }}</b></div>
      @endif
    </div>

    <h2 class="sec">{{ App\Models\Setting::text('bill_billed_to') }}</h2>
    <div class="facts" style="margin-top:0">
      <div><span>Name</span><b>{{ $order->customer_name }}</b></div>
      <div><span>Phone</span><b>{{ $order->customer_phone }}</b></div>
      <div><span>Email</span><b>{{ $order->customer_email ?: '—' }}</b></div>
      <div><span>Address</span><b>{{ $order->customer_address }}</b></div>
    </div>

    <h2 class="sec">{{ App\Models\Setting::text('bill_items') }}</h2>
    <table>
      <thead>
        <tr>
          <th>Item</th>
          <th class="r">Qty</th>
          <th class="r">Unit price</th>
          <th class="r">Amount</th>
        </tr>
      </thead>
      <tbody>
        @foreach($lines as $line)
        <tr>
          <td>{{ $line['name'] ?? 'Item' }}<span class="sku">SKU: {{ $line['sku'] ?? '—' }}</span></td>
          <td class="r">{{ (int) ($line['qty'] ?? 1) }}</td>
          <td class="r">₹{{ number_format((float) ($line['price'] ?? 0), 0) }}</td>
          <td class="r">₹{{ number_format((float) ($line['price'] ?? 0) * (int) ($line['qty'] ?? 1), 0) }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>

    <table class="totals">
      <tbody>
        <tr><td>{{ App\Models\Setting::text('bill_subtotal_label') }}</td><td class="r">₹{{ number_format($subtotal, 0) }}</td></tr>
        @if($upliftAmount > 0.005)
        <tr><td>Delivery pricing{{ $upliftPct !== null ? ' (' . $upliftPct . '%)' : '' }}</td><td class="r">₹{{ number_format($upliftAmount, 0) }}</td></tr>
        @endif
        <tr><td>{{ App\Models\Setting::text('bill_shipping_label') }}</td><td class="r">₹{{ number_format($shipping, 0) }}</td></tr>
        <tr class="grand"><td>Total</td><td class="r">₹{{ number_format((float) $order->amount, 0) }}</td></tr>
      </tbody>
    </table>

    <div class="pay">
      <div><span>Order status</span><b>{{ ucfirst($order->status) }}</b></div>
      <div><span>Currency</span><b>{{ App\Models\Setting::text('bill_currency_line') }}</b></div>
    </div>
  </div>

  <div class="foot">
    {{ $invoice['note'] }}<br>
    Questions? Email <b>{{ $invoice['email'] }}</b> quoting invoice <b>{{ $order->order_reference }}</b>.
  </div>
</div>

<div class="actions">
  <a class="btn ghost" href="{{ url()->previous() }}">← Back</a>
  <button class="btn" type="button" onclick="window.print()">Print / Save as PDF</button>
</div>

</body>
</html>
