@extends('layouts.app')

@section('title', 'My Account' . App\Models\Setting::text('seo_title_suffix'))
@section('meta_robots', 'noindex, follow')

@section('page_hero')
<section class="page-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal"><a href="{{ route('home') }}">Home</a><span>/</span>My Account</div>
    <h1 class="reveal" style="--d:.1s">My Account</h1>
    <p class="reveal" style="--d:.2s">Manage your profile and settings.</p>
  </div>
</section>
@endsection

@section('content')
<main>
  <section class="auth-sec">
    <div class="wrap">

      @if(auth()->check())
      <div class="account-tabs" style="margin-bottom:24px">
        <a class="tag {{ request('tab') !== 'orders' ? 'on' : 'off' }}" href="{{ url()->current() ?: route('account') }}" style="text-decoration:none;display:inline-block;padding:10px 22px;border-radius:6px">Account Settings</a>
        <a class="tag {{ request('tab') === 'orders' ? 'on' : 'off' }}" href="{{ url()->current() ?: route('account') }}?tab=orders" style="text-decoration:none;display:inline-block;padding:10px 22px;border-radius:6px">My Orders</a>
      </div>

      @if(request('tab') === 'orders')
      @if($orders && count($orders) > 0)
      <div class="auth-card reveal">
        <div class="eyebrow">YOUR ORDERS</div>
        <h2 style="margin-bottom:18px">Order History</h2>

        @foreach($orders as $order)
        @php
          $statusColor = match ($order->status) {
            'delivered', 'shipped' => '#3a8a5c',
            'confirmed' => '#b8860b',
            'cancelled' => '#a0522d',
            default => '#8b8071',
          };
        @endphp
        <div class="order-item" style="border:1px solid rgba(232,207,154,.25);border-radius:10px;padding:18px 20px;margin-bottom:16px;background:#fffdf8">
          <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:14px;margin-bottom:14px">
            <div style="display:flex;gap:8px;flex-wrap:wrap">
              <span style="display:inline-block;font-size:11px;padding:5px 12px;border-radius:999px;background:#14100d;color:#e9d9b0;border:1px solid rgba(232,207,154,.3);letter-spacing:.6px;text-transform:uppercase;font-weight:500">{{ strtoupper($order->payment_method) }}</span>
              <span style="display:inline-block;font-size:11px;padding:5px 12px;border-radius:999px;background:{{$statusColor}}22;color:{{$statusColor}};border:1px solid {{$statusColor}}55;letter-spacing:.6px;text-transform:uppercase;font-weight:500">{{ ucfirst($order->status) }}</span>
            </div>
            <div style="text-align:right">
              <div style="font-size:22px;font-weight:700;color:#241d16;letter-spacing:.3px">₹{{ number_format($order->amount) }}</div>
              <div class="muted" style="font-size:12px;color:#8b8071">{{ $order->created_at?->format('d M Y, h:i A') }}</div>
            </div>
          </div>

          <div class="order-ref" style="font-size:12px;color:#8b8071;margin-bottom:14px;letter-spacing:.4px">Order #{{ $order->order_reference }}</div>

          <table style="width:100%;border-collapse:collapse;font-size:14px">
            <tr style="background:#14100d;color:#e9d9b0">
              <th style="padding:9px 12px;text-align:left;font-weight:400;font-size:11px;letter-spacing:1px;text-transform:uppercase">Item</th>
              <th style="padding:9px 12px;text-align:center;font-weight:400;font-size:11px;letter-spacing:1px;text-transform:uppercase">Qty</th>
              <th style="padding:9px 12px;text-align:right;font-weight:400;font-size:11px;letter-spacing:1px;text-transform:uppercase">Price</th>
            </tr>
            @foreach($order->lines() as $line)
            <tr>
              <td style="padding:9px 12px;border-bottom:1px solid rgba(232,207,154,.2);color:#241d16">
                <span style="color:#241d16">{{ $line['name'] }}</span><br>
                <span class="muted" style="font-size:11px">SKU: {{ $line['sku'] }}</span>
              </td>
              <td style="padding:9px 12px;border-bottom:1px solid rgba(232,207,154,.2);text-align:center;color:#241d16">{{ $line['qty'] }}</td>
              <td style="padding:9px 12px;border-bottom:1px solid rgba(232,207,154,.2);text-align:right;color:#241d16">₹{{ number_format($line['price'] * $line['qty']) }}</td>
            </tr>
            @endforeach
          </table>

          <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:14px;margin-top:14px">
            <div style="flex:1">
              @if($order->customer_address)
              <div style="font-size:12px;color:#8b8071;line-height:1.5">
                <span style="color:#241d16;font-weight:500">Ships to</span><br>
                {{ $order->customer_name }}<br>
                {{ $order->customer_address }}<br>
                @if($order->customer_phone)<span class="muted">{{ $order->customer_phone }}</span>@endif
              </div>
              @endif
              @if(!empty($order->razorpay_payment_id))
              <div class="muted" style="font-size:11px;color:#8b8071;margin-top:6px">Payment ID: {{ $order->razorpay_payment_id }}</div>
              @endif
            </div>
            <a href="{{ URL::signedRoute('bill', ['order' => $order->id]) }}" style="flex-shrink:0;display:inline-block;background:#14100d;color:#e9d9b0;padding:10px 22px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:500;letter-spacing:.5px;white-space:nowrap">VIEW BILL</a>
          </div>
        </div>
        @endforeach

        @if($orders->count() > 20)
        <p class="muted" style="text-align:center;margin-top:10px">More orders available — <a href="{{ route('admin.orders.index') }}">view all in admin</a></p>
        @endif
      </div>
      @else
      <div class="auth-card reveal">
        <div class="eyebrow">YOUR ORDERS</div>
        <h2 style="margin-bottom:18px">Order History</h2>
        <p class="sum-note">You haven't placed any orders yet.</p>
        <a class="btn-gold" href="{{ route('sarees') }}" style="display:inline-block;margin-top:12px">SHOP NOW</a>
      </div>
      @endif

      @else
      <div class="account-grid">
        <div class="auth-card reveal">
          <div class="eyebrow">PROFILE</div>
          <h2 style="margin-bottom:22px">Your Details</h2>

          @if($errors->any() && $errors->hasAny(['name','email','phone']))
          <p class="sum-note" style="color:#e08080;margin-bottom:16px">{{ $errors->first() }}</p>
          @endif

          <form method="POST" action="{{ route('account.profile') }}">
            @csrf
            <div class="field">
              <label for="accName">Full Name</label>
              <input id="accName" name="name" type="text" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="field">
              <label for="accEmail">Email</label>
              <input id="accEmail" name="email" type="email" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="field">
              <label for="accPhone">Phone</label>
              <input id="accPhone" name="phone" type="tel" placeholder="+91 ..." value="{{ old('phone', $user->phone) }}">
            </div>
            <button class="btn-gold auth-btn" type="submit">SAVE CHANGES</button>
          </form>
        </div>

        <div class="auth-card reveal" style="--d:.1s">
          <div class="eyebrow">SECURITY</div>
          <h2 style="margin-bottom:22px">Change Password</h2>

          @if($errors->any() && $errors->hasAny(['current_password','password']))
          <p class="sum-note" style="color:#e08080;margin-bottom:16px">{{ $errors->first() }}</p>
          @endif

          <form method="POST" action="{{ route('account.password') }}">
            @csrf
            <div class="field">
              <label for="accCurPass">Current Password</label>
              <input id="accCurPass" name="current_password" type="password" required>
            </div>
            <div class="field">
              <label for="accNewPass">New Password</label>
              <input id="accNewPass" name="password" type="password" minlength="8" required>
            </div>
            <div class="field">
              <label for="accNewPassConfirm">Confirm New Password</label>
              <input id="accNewPassConfirm" name="password_confirmation" type="password" minlength="8" required>
            </div>
            <button class="btn-gold auth-btn" type="submit">UPDATE PASSWORD</button>
          </form>

          @if(auth()->user()->is_admin)
          <div style="margin-top:26px;border-top:1px solid rgba(232,207,154,.25);padding-top:18px">
            <a class="btn-gold auth-btn" href="{{ route('admin.dashboard') }}" style="display:inline-block">OPEN ADMIN DASHBOARD</a>
          </div>
          @endif

          <form method="POST" action="{{ route('logout') }}" style="margin-top:26px">
            @csrf
            <button class="auth-logout" type="submit">Sign out</button>
          </form>
        </div>
      </div>
      @endif

      @else
      <div class="auth-card reveal">
        <div class="auth-tabs">
          <span class="auth-tab active">Login</span>
          <a class="auth-tab" href="{{ route('register') }}">Sign Up</a>
        </div>

        @if($errors->has('email'))
        <p class="sum-note" style="color:#e08080;margin-bottom:16px">{{ $errors->first('email') }}</p>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
          @csrf
          <div class="field">
            <label for="lbEmail">Email</label>
            <input id="lbEmail" name="email" type="email" placeholder="you@example.com" value="{{ old('email') }}" required>
          </div>
          <div class="field">
            <label for="lbPass">Password</label>
            <input id="lbPass" name="password" type="password" placeholder="••••••••" required>
          </div>
          <label class="auth-remember">
            <input type="checkbox" name="remember" value="1"> Remember me
          </label>
          <button class="btn-gold auth-btn" type="submit">SIGN IN
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </button>
        </form>

        <div style="margin-top:22px;padding-top:18px;border-top:1px solid rgba(232,207,154,.25);text-align:center">
          <p class="sum-note" style="margin-bottom:14px;font-size:13px">New user?</p>
          <a class="btn-gold" href="{{ route('register') }}" style="display:inline-block">CREATE ACCOUNT
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        </div>
      </div>
      @endif

      </div>
    </div>
  </section>
</main>
@endsection
