@extends('admin.layout')

@section('title', 'Orders')

@section('content')
<h1>Orders</h1>
<p>{{ $totalCount }} order{{ $totalCount === 1 ? '' : 's' }} placed &middot; ₹{{ number_format($revenue) }} in non-cancelled sales.</p>

<div class="cards">
  @foreach($statuses as $s)
    <div class="card {{ $status === $s ? 'ok' : '' }}">
      <b>{{ $counts[$s] ?? 0 }}</b>
      <span>{{ ucfirst($s) }}</span>
    </div>
  @endforeach
</div>

<div class="filters" style="margin:16px 0;display:flex;gap:8px;flex-wrap:wrap">
  <a class="tag {{ $status === null ? 'on' : '' }}" href="{{ route('admin.orders.index') }}">All ({{ $totalCount }})</a>
  @foreach($statuses as $s)
    <a class="tag {{ $status === $s ? 'on' : 'off' }}" href="{{ route('admin.orders.index', ['status' => $s]) }}">
      {{ ucfirst($s) }} ({{ $counts[$s] ?? 0 }})
    </a>
  @endforeach
</div>

@if($orders->isEmpty())
  <div class="empty">No orders{{ $status ? ' with status "' . $status . '"' : '' }} yet.</div>
@else
<table>
  <thead>
    <tr>
      <th>Reference</th><th>Customer</th><th>Contact</th><th>Items</th>
      <th class="num">Amount</th><th>Payment</th><th>Placed</th><th>Status</th>
    </tr>
  </thead>
  <tbody>
  @foreach($orders as $order)
    <tr>
      <td class="mono">{{ $order->order_reference }}</td>
      <td>
        {{ $order->customer_name }}
        <div class="muted" style="font-size:12px">{{ $order->customer_address }}</div>
      </td>
      <td class="muted">
        @if($order->customer_email)<a href="mailto:{{ $order->customer_email }}">{{ $order->customer_email }}</a><br>@endif
        {{ $order->customer_phone }}
      </td>
      <td>
        @foreach($order->lines() as $line)
          <div>{{ $line['qty'] }} &times; {{ $line['name'] }} <span class="muted">({{ $line['sku'] }})</span></div>
        @endforeach
      </td>
      <td class="num">₹{{ number_format($order->amount) }}</td>
      <td><span class="tag {{ $order->status === 'delivered' ? 'on' : 'off' }}">{{ strtoupper($order->payment_method) }}</span></td>
      <td class="muted">{{ $order->created_at?->format('d M Y, H:i') }}</td>
      <td>
        <form method="POST" action="{{ route('admin.orders.status', $order) }}" style="display:flex;gap:6px;align-items:center">
          @csrf
          @method('PATCH')
          <select name="status" onchange="this.form.submit()">
            @foreach($statuses as $s)
              <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
            @endforeach
          </select>
          <noscript><button type="submit" class="btn">Save</button></noscript>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>

{{ $orders->links() }}
@endif
@endsection
