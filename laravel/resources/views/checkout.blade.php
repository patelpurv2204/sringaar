@extends('layouts.app')

@section('page_hero')
<!-- ============ PAGE HEADER ============ -->
<section class="page-hero pd-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal"><a href="{{ route('home') }}">Home</a><span>/</span>Checkout</div>
    <h1 class="reveal" style="--d:.1s">Checkout</h1>
    <p class="reveal" style="--d:.2s">Review your order and confirm — cash on delivery available across India.</p>
  </div>
</section>
@endsection

@section('content')
<main>
  <section class="checkout-sec">
    <div class="wrap checkout-grid">
      <form class="contact-form reveal" id="checkoutForm" novalidate>
        <div class="eyebrow">SHIPPING DETAILS</div>
        <div class="field"><label for="coName">Full Name</label><input id="coName" type="text" placeholder="Ananya Sharma" required></div>
        <div class="field"><label for="coPhone">Phone</label><input id="coPhone" type="tel" placeholder="+91 ..." required></div>
        <div class="field"><label for="coAddr">Address</label><textarea id="coAddr" rows="3" placeholder="House no, street, city, PIN code" required></textarea></div>
        <div class="field"><label for="coPay">Payment</label>
          <select id="coPay">
            <option value="cod">Cash on Delivery</option>
            <option value="upi">UPI</option>
            <option value="card">Card</option>
          </select>
        </div>
        <button class="btn-gold" type="submit" id="placeOrder">PLACE ORDER
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </button>
      </form>
      <aside class="order-summary reveal" style="--d:.15s" id="orderSummary">
        <div class="eyebrow">YOUR ORDER</div>
        <div id="orderItems"></div>
        <div class="sum-row total"><span>Total</span><b id="orderTotal"></b></div>
        <p class="sum-note">Free shipping &middot; Dispatch in 2&ndash;3 days &middot; 7-day returns</p>
      </aside>
    </div>
    <div class="wrap" id="orderDone" hidden>
      <div class="order-done reveal in">
        <div class="od-tick">✓</div>
        <h2>Order Placed!</h2>
        <p>Thank you — your saree is being prepared with care. We&rsquo;ll call you to confirm delivery.</p>
        <a class="btn-gold" href="{{ route('sarees') }}">CONTINUE SHOPPING</a>
      </div>
    </div>
  </section>
</main>
@endsection
