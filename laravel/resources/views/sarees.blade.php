@extends('layouts.app')

@section('page_hero')
<!-- ============ PAGE HEADER ============ -->
<section class="page-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal"><a href="{{ route('home') }}">Home</a><span>/</span>Sarees</div>
    <h1 class="reveal" style="--d:.1s">The Saree Edit</h1>
    <p class="reveal" style="--d:.2s">Every drape, handpicked from the looms of Banaras, Kanchipuram and beyond.</p>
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
  <section class="shop-sec">
    <div class="wrap">
      <div class="filter-bar reveal">
        <button class="chip active" data-filter="all">All</button>
        @foreach($categories as $c)
        <button class="chip" data-filter="{{ $c->slug }}">{{ $c->name }}</button>
        @endforeach
      </div>
      <div class="shop-controls"></div>
      <div class="prod-grid">
        @foreach($products as $i => $p)
        @include('partials.product-card', ['p' => $p, 'd' => 0.05 + $i * 0.05])
        @endforeach
      </div>
      <p class="no-results reveal" hidden>No sarees found in this category yet &mdash; new weaves are on their way.</p>
    </div>
  </section>
</main>
@endsection
