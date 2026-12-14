@extends('layouts.app')

@section('title', App\Models\Setting::text('seo_title_contact'))
@section('meta_description', App\Models\Setting::text('seo_desc_contact'))

@section('page_hero')
<!-- ============ PAGE HEADER ============ -->
<section class="page-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal"><a href="{{ route('home') }}">Home</a><span>/</span>Contact</div>
    <h1 class="reveal" style="--d:.1s">{{ App\Models\Setting::text('contact_page_title') }}</h1>
    <p class="reveal" style="--d:.2s">{{ App\Models\Setting::text('contact_page_subtitle') }}</p>
  </div>
  <svg class="deco deco-r" viewBox="0 0 200 300" stroke-width="1.1" aria-hidden="true">
    <path d="M30 295 C70 230 45 160 95 105 S150 55 175 25"/>
    <path d="M60 250 c-18-10-30-2-34 14 16 6 28 1 34-14Z"/>
    <path d="M78 180 c16-14 30-9 37 6-15 9-29 6-37-6Z"/>
    <circle cx="110" cy="88" r="7"/><circle cx="97" cy="76" r="7"/><circle cx="123" cy="76" r="7"/><circle cx="103" cy="63" r="7"/><circle cx="117" cy="63" r="7"/>
    <path d="M130 140 c20 6 34 0 40-16-18-8-33-3-40 16Z"/>
  </svg>
</section>
@endsection

@section('content')
<main>
  <section class="contact-sec">
    <div class="wrap contact-grid">
      <div class="contact-info reveal">
        <div class="eyebrow">{{ App\Models\Setting::text('contact_eyebrow') }}</div>
        <h2>{{ App\Models\Setting::text('contact_heading') }}</h2>
        <p class="c-lead">{{ App\Models\Setting::text('contact_lead') }}</p>
        <div class="c-row">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 21s-7-5.1-7-11a7 7 0 0 1 14 0c0 5.9-7 11-7 11Z"/><circle cx="12" cy="10" r="2.6"/></svg>
          <div><b>{{ App\Models\Setting::text('contact_label_address') }}</b><span>{{ App\Models\Setting::text('contact_address') }}</span></div>
        </div>
        <div class="c-row">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.4 2.1L8.1 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.6 1.9Z"/></svg>
          <div><b>{{ App\Models\Setting::text('contact_label_phone') }}</b><span>{{ App\Models\Setting::text('contact_phone') }}</span></div>
        </div>
        <div class="c-row">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
          <div><b>{{ App\Models\Setting::text('contact_label_email') }}</b><span>{{ App\Models\Setting::text('contact_email') }}</span></div>
        </div>
        <div class="c-row">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
          <div><b>{{ App\Models\Setting::text('contact_label_hours') }}</b><span>{{ App\Models\Setting::text('contact_hours') }}</span></div>
        </div>
      </div>
      <form class="contact-form reveal" id="contactForm" method="POST" action="{{ route('contact.submit') }}" style="--d:.15s">
        @csrf
        <div class="field"><label for="cfName">Your Name</label><input id="cfName" name="name" type="text" placeholder="Ananya Sharma" value="{{ old('name') }}" required></div>
        <div class="field"><label for="cfEmail">Email</label><input id="cfEmail" name="email" type="email" placeholder="you@example.com" value="{{ old('email') }}" required></div>
        <div class="field"><label for="cfPhone">Phone (optional)</label><input id="cfPhone" name="phone" type="tel" placeholder="+91 ..." value="{{ old('phone') }}"></div>
        <div class="field"><label for="cfMsg">Message</label><textarea id="cfMsg" name="message" rows="5" placeholder="Tell us what you&rsquo;re looking for..." required>{{ old('message') }}</textarea></div>
        @if(session('contact_ok'))
        <p class="sum-note" style="color:var(--gold-2);margin-bottom:14px">{{ session('contact_ok') }}</p>
        @endif
        @if($errors->any())
        <p class="sum-note" style="color:#e08080;margin-bottom:14px">{{ $errors->first() }}</p>
        @endif
        <button class="btn-gold" type="submit">{{ App\Models\Setting::text('contact_submit') }}
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </button>
      </form>
    </div>
  </section>
</main>
@endsection
