<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('title', 'Sringaar — Timeless Elegance in Every Drape')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,500;1,600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<script>document.documentElement.classList.add('anim')</script>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="icon" type="image/jpeg" href="{{ asset('img/logo.jpeg') }}">
<link rel="apple-touch-icon" href="{{ asset('img/logo.jpeg') }}">
<meta name="theme-color" content="#0d0b0a">
<meta property="og:title" content="@yield('og_title', 'Sringaar — Timeless Elegance in Every Drape')">
<meta property="og:description" content="@yield('og_description', 'Handcrafted sarees from the looms of Banaras, Kanchipuram and beyond — delivered across India.')">
<meta property="og:image" content="{{ asset('img/logo.jpeg') }}">
<meta property="og:type" content="website">
<meta name="twitter:card" content="summary_large_image">
@stack('head')
<noscript><style>.loader{display:none!important}body{overflow:auto!important}</style></noscript>
</head>
<body @if(request()->routeIs('home')) class="is-loading" @endif>

@if(session('auth_ok'))
<div class="wrap" style="padding-top:14px"><p class="sum-note" style="color:var(--gold-2)">{{ session('auth_ok') }}</p></div>
@endif

{{-- PRELOADER (home only) --}}
@if(request()->routeIs('home'))
<div class="loader" id="loader">
  <img class="logo-img" src="{{ asset('img/logo.jpeg') }}" alt="Sringaar logo">
  <div class="lname">Sringaar</div>
  <div class="ltag">TRADITION MEETS TIMELESS BEAUTY</div>
  <div class="lbar"><i></i></div>
</div>
@else
{{-- ANNOUNCEMENT BAR --}}
<div class="announce" id="announceBar">
  <div class="wrap announce-inner">
    <span>&#10022; {{ App\Models\Setting::get('announce_text', 'Free shipping across India · Easy 7-day returns · COD available') }} &#10022;</span>
    <button class="announce-x" id="announceX" aria-label="Dismiss">&times;</button>
  </div>
</div>
@endif

{{-- CURSOR / PROGRESS --}}
<div class="cursor" id="cursor" aria-hidden="true"></div>
<div class="cursor-dot" id="cursorDot" aria-hidden="true"></div>
<div class="scroll-progress" aria-hidden="true"><i id="progressBar"></i></div>

{{-- SILK VEIL PAGE TRANSITION --}}
<div class="veil" id="veil" aria-hidden="true">
  <div class="pane"></div><div class="pane"></div><div class="pane"></div><div class="pane"></div>
</div>

{{-- STICKY BAR --}}
<div class="sticky-bar" id="stickyBar">
  <div class="wrap sb-inner">
    <nav class="sb-nav">
      <a href="{{ route('home') }}" @if(request()->routeIs('home')) class="active" @endif>Home</a>
      <a href="{{ route('sarees') }}" @if(request()->routeIs('sarees')) class="active" @elseif(request()->routeIs('collections')) class="active" @endif>Shop</a>
      <a href="{{ route('collections') }}" @if(request()->routeIs('collections')) class="active" @endif>Collections</a>
      <a href="{{ route('about') }}" @if(request()->routeIs('about')) class="active" @endif>About Us</a>
      <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) class="active" @endif>Contact</a>
    </nav>
    <a class="sb-brand" href="{{ route('home') }}"><img class="logo-img sm" src="{{ asset('img/logo.jpeg') }}" alt="Sringaar logo"><span>Sringaar</span></a>
    <span class="cart-wrap cart-hook sb-cart" title="Cart">
      <svg class="icon-btn" viewBox="0 0 24 24"><path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6 5 2H2"/><circle cx="9" cy="20" r="1.2"/><circle cx="17" cy="20" r="1.2"/></svg>
      <span class="cart-badge">0</span>
    </span>
  </div>
</div>

@yield('page_hero')

@yield('content')

{{-- NEWSLETTER BAND --}}
@section('newsletter')
<section class="news-band">
  <div class="wrap news-inner reveal">
    <div class="news-copy">
      <div class="eyebrow">JOIN THE SRINGAAR CIRCLE</div>
      <h2>First access to new weaves</h2>
      <p>Subscribe and get <b>10% off</b> your first order, plus early drops, festive offers and styling stories.</p>
    </div>
    <form class="news-big" id="newsBandForm">
      <input type="email" placeholder="Your email address" aria-label="Email address" required>
      <button type="submit" class="btn-gold">GET 10% OFF
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </button>
    </form>
  </div>
  <svg class="deco deco-l" viewBox="0 0 200 300" stroke-width="1.2" aria-hidden="true">
    <path d="M30 295 C70 230 45 160 95 105 S150 55 175 25"/>
    <circle cx="110" cy="88" r="7"/><circle cx="97" cy="76" r="7"/><circle cx="123" cy="76" r="7"/>
  </svg>
</section>
@show

{{-- FOOTER --}}
@include('partials.footer')

{{-- QUICK VIEW MODAL --}}
@include('partials.quickview')

{{-- WHATSAPP FLOAT --}}
@php
  $waNumber  = preg_replace('/\D/', '', App\Models\Setting::get('whatsapp_number', '919999999999'));
  $waMessage = urlencode(App\Models\Setting::get('whatsapp_message', 'Hi Sringaar! I have a question about a saree.'));
@endphp
<a class="wa-float" id="waFloat" href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <svg viewBox="0 0 24 24"><path d="M20 12a8 8 0 0 1-11.9 7L4 20l1.1-3.9A8 8 0 1 1 20 12Z"/><path d="M9 9.5c.5 3 2.5 5 5.5 5.5l1-1.5 2 1c-.5 1.5-2 2-3.5 1.5-3-1-5.5-3.5-6.5-6.5C8 8.5 8.5 7 10 6.5l1 2Z"/></svg>
</a>

<div class="toast" id="toast"></div>

{{-- Server-rendered catalog for the frontend (same shape as the old products.js PRODUCTS) --}}
<script>window.SR_CATALOG_DATA = @json(App\Models\Product::orderBy('id')->get()->map->toCatalog());</script>
<script>window.SR_CATEGORY_DATA = @json(App\Models\Category::ordered()->get()->map(fn ($c) => ['name' => $c->name, 'slug' => $c->slug, 'image' => $c->image]));</script>
<script src="{{ asset('js/catalog.js') }}"></script>
<script src="{{ asset('js/currency.js') }}" defer></script>
<script src="{{ asset('js/script.js') }}" defer></script>
</body>
</html>
