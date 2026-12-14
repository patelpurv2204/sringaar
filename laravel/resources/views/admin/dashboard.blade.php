@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<h1>Dashboard</h1>
@php
use App\Models\Setting;
@endphp
<p>Welcome back, {{ auth()->user()->name }}. Here's what's happening in the store.</p>

<div class="cards">
  <div class="card {{ $pendingOrders ? 'alert' : '' }}"><b>{{ $pendingOrders }}</b><span>Pending orders</span></div>
  <div class="card"><b>₹{{ number_format($revenue) }}</b><span>Sales (non-cancelled)</span></div>
  <div class="card"><b>{{ $products }}</b><span>Products</span></div>
  <div class="card"><b>{{ $activeProducts }}</b><span>Live products</span></div>
  <div class="card"><b>{{ $categories }}</b><span>Categories</span></div>
  <div class="card"><b>{{ $slides }}</b><span>Hero slides</span></div>
  <div class="card"><b>{{ $bands }}</b><span>Collection bands</span></div>
  <div class="card {{ $lowStock ? 'alert' : '' }}"><b>{{ $lowStock }}</b><span>Low stock (≤5)</span></div>
</div>

<h2>Quick actions</h2>
<div class="quick">
  <a href="{{ route('admin.orders.index') }}">Orders <em>{{ $orders }} placed &middot; {{ $pendingOrders }} to fulfil →</em></a>
  <a href="{{ route('admin.products.create') }}">New product <em>Add a saree →</em></a>
  <a href="{{ route('admin.content.index') }}">Site content <em>Edit text & images →</em></a>
  <a href="{{ route('admin.hero-slides.index') }}">Hero slides <em>Home slider →</em></a>
  <a href="{{ route('admin.categories.index') }}">Categories <em>Shop filters →</em></a>
  <a href="{{ route('admin.razorpay') }}" class="{{ Setting::razorpayEnabled() && Setting::razorpayKeyId() !== '' ? '' : 'muted' }}">
    Razorpay payment <em>{{ Setting::razorpayEnabled() && Setting::razorpayKeyId() !== '' ? 'Configure online payments →' : 'Set up Razorpay →' }}</em>
  </a>
</div>

<div class="card {{ (Setting::razorpayEnabled() && Setting::razorpayKeyId() !== '') ? 'ok' : 'alert' }}" style="margin-top:16px">
  <b>{{ Setting::razorpayEnabled() && Setting::razorpayKeyId() !== '' ? 'Razorpay ready' : 'Razorpay not set' }}</b>
  <span>@if(Setting::razorpayEnabled() && Setting::razorpayKeyId() !== '')
    Online payments live — <code>{{ Setting::razorpayKeyId() }}</code>
  @else
    Set keys in <a href="{{ route('admin.razorpay') }}">Razorpay payment settings</a>
  @endif</span>
</div>

<h2>Recent orders</h2>
@if($recentOrders->isEmpty())
  <div class="empty">No orders yet.</div>
@else
<table>
  <thead>
    <tr><th>Reference</th><th>Customer</th><th class="num">Amount</th><th>Payment</th><th>Status</th></tr>
  </thead>
  <tbody>
  @foreach($recentOrders as $order)
    <tr>
      <td class="mono"><a href="{{ route('admin.orders.index') }}">{{ $order->order_reference }}</a></td>
      <td>{{ $order->customer_name }}<div class="muted" style="font-size:12px">{{ $order->customer_phone }}</div></td>
      <td class="num">₹{{ number_format($order->amount) }}</td>
      <td class="muted">{{ strtoupper($order->payment_method) }}</td>
      <td><span class="tag {{ $order->status === 'delivered' ? 'on' : 'off' }}">{{ ucfirst($order->status) }}</span></td>
    </tr>
  @endforeach
  </tbody>
</table>
@endif

<h2>Recently updated products</h2>
@if($recent->isEmpty())
  <div class="empty">No products yet — <a href="{{ route('admin.products.create') }}">create your first one</a>.</div>
@else
<table>
  <thead>
    <tr><th></th><th>Name</th><th>SKU</th><th>Category</th><th class="num">Price</th><th>Status</th></tr>
  </thead>
  <tbody>
  @foreach($recent as $p)
    <tr>
      <td>@if($p->image)<img class="thumb" src="{{ $p->image }}" alt="">@endif</td>
      <td>
        <a href="{{ route('admin.products.edit', $p) }}">{{ $p->name }}</a>
        @if($p->status)
          <a href="{{ route('product.show', $p->sku) }}" target="_blank" rel="noopener"
             title="Open the live product page in a new tab" style="font-size:12px;opacity:.75;margin-left:6px">View ↗</a>
        @endif
      </td>
      <td class="mono">{{ $p->sku }}</td>
      <td class="muted">{{ $p->category?->name ?? '—' }}</td>
      <td class="num">₹{{ number_format($p->price) }}</td>
      <td>
        <span class="tag {{ $p->status ? 'on' : 'off' }}">{{ $p->status ? 'Live' : 'Draft' }}</span>
        @if($p->is_featured)<span class="tag gold">Featured</span>@endif
        @if($p->is_new)<span class="tag gold">New</span>@endif
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
@endif
@endsection
