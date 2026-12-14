{{-- Transactional page: no unique content to rank on, so keep it out of the index
     (the page stays crawlable so Google can read this directive). --}}
@extends('layouts.app')

@section('title', App\Models\Setting::text('checkout_title') . App\Models\Setting::text('seo_title_suffix'))
@section('meta_description', App\Models\Setting::text('checkout_subtitle'))
@section('meta_robots', 'noindex, follow')

@section('page_hero')
<!-- ============ PAGE HEADER ============ -->
<section class="page-hero pd-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal"><a href="{{ route('home') }}">Home</a><span>/</span>Checkout</div>
    <h1 class="reveal" style="--d:.1s">{{ App\Models\Setting::text('checkout_title') }}</h1>
    <p class="reveal" style="--d:.2s">{{ App\Models\Setting::text('checkout_subtitle') }}</p>
  </div>
</section>
@endsection

@section('content')
<main>
  <section class="checkout-sec">
    <div class="wrap checkout-grid">
      <form class="contact-form reveal" id="checkoutForm" novalidate>
        <div class="eyebrow">{{ App\Models\Setting::text('checkout_shipping_eyebrow') }}</div>
        <div class="field"><label for="coName">{{ App\Models\Setting::text('checkout_label_name') }}</label><input id="coName" type="text" placeholder="Ananya Sharma" required></div>
        <div class="field"><label for="coPhone">{{ App\Models\Setting::text('checkout_label_phone') }}</label><input id="coPhone" type="tel" placeholder="+91 ..." required></div>
        <div class="field"><label for="coEmail">{{ App\Models\Setting::text('checkout_label_email') }} <span style="opacity:.7;font-size:.85em">(your bill arrives here)</span></label><input id="coEmail" type="email" placeholder="you@example.com" required></div>
        <div class="field"><label for="coAddr">{{ App\Models\Setting::text('checkout_label_address') }}</label><textarea id="coAddr" rows="3" placeholder="House no, street, city, PIN code" required></textarea></div>
        <div class="field"><label for="coPay">{{ App\Models\Setting::text('checkout_label_payment') }}</label>
          <select id="coPay">
            <option value="cod">Cash on Delivery</option>
            <option value="upi">UPI</option>
            <option value="card">Card</option>
            @if(App\Models\Setting::razorpayEnabled())
            <option value="razorpay">Online Payment (Razorpay — UPI/Card/NetBanking)</option>
            @endif
          </select>
        </div>
        <button class="btn-gold" type="submit" id="placeOrder">{{ App\Models\Setting::text('checkout_place_order') }}
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </button>
      </form>
      <aside class="order-summary reveal" style="--d:.15s" id="orderSummary">
        <div class="eyebrow">{{ App\Models\Setting::text('checkout_order_eyebrow') }}</div>
        <div id="orderItems"></div>
        <div class="sum-row total"><span>Total</span><b id="orderTotal"></b></div>
        <p class="sum-note">{{ App\Models\Setting::text('checkout_note') }}</p>
      </aside>
    </div>
    <div class="wrap" id="orderDone" hidden>
      <div class="order-done reveal in">
        <div class="od-tick">✓</div>
        <h2>{{ App\Models\Setting::text('checkout_done_title') }}</h2>
        <p>{{ App\Models\Setting::text('checkout_done_text') }}</p>
        <p id="odRef" hidden style="font-family:monospace;letter-spacing:.5px;color:#d9b45a;margin-bottom:6px"></p>
        <p id="odBill" hidden style="margin:0">
          <a id="odBillLink" class="btn-line" href="#" target="_blank" rel="noopener">{{ App\Models\Setting::text('checkout_bill_link') }}</a>
        </p>
        <div class="order-done-actions reveal" style="margin-top:18px;display:flex;gap:12px;flex-wrap:wrap">
          <a class="btn-gold" href="{{ route('sarees') }}">{{ App\Models\Setting::text('checkout_continue') }}</a>
          <a class="btn-line" href="{{ route('checkout') }}">{{ App\Models\Setting::text('checkout_again') }}</a>
        </div>
      </div>
    </div>
  </section>
@endsection
