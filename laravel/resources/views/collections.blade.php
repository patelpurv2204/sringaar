@extends('layouts.app')

@section('title', App\Models\Setting::text('seo_title_collections'))
@section('meta_description', App\Models\Setting::text('seo_desc_collections'))

@section('page_hero')
<!-- ============ PAGE HEADER ============ -->
<section class="page-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal"><a href="{{ route('home') }}">Home</a><span>/</span>Collections</div>
    <h1 class="reveal" style="--d:.1s">{{ App\Models\Setting::text('collections_title') }}</h1>
    <p class="reveal" style="--d:.2s">{{ App\Models\Setting::text('collections_subtitle') }}</p>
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
  @php($marquee = collect(explode('✦', App\Models\Setting::text('collections_marquee')))->map(fn ($s) => e(trim($s)))->filter()->implode(' <b>✦</b> '))
  <section class="marquee reveal" aria-hidden="true">
    <div class="marquee-track">
      <span>{!! $marquee !!}</span>
      <span>{!! $marquee !!}</span>
    </div>
  </section>

  @foreach($bands as $i => $band)
  <section class="edit-band reveal {{ $band->flip ? 'flip' : '' }}" style="--d:{{ 0.1 + $i * 0.05 }}s">
    <div class="edit-media"><img src="{{ $band->image }}" alt="{{ $band->title }}" loading="lazy"></div>
    <div class="edit-copy">
      <div class="eyebrow">{{ $band->eyebrow }}</div>
      <h3>{{ $band->title }}</h3>
      <p>{{ $band->description }}</p>
      <a class="btn-line magnetic" href="{{ $band->link_url ?: route('sarees') }}">{{ $band->link_text }}
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </a>
    </div>
  </section>
  @endforeach

  <section class="featured">
    <div class="wrap">
      <div class="feat-grid">
        <div class="feat-intro reveal">
          <div class="eyebrow">{{ App\Models\Setting::text('collections_arrivals_eyebrow') }}</div>
          <h2>{{ App\Models\Setting::text('collections_arrivals_title') }}</h2>
          <p>{{ App\Models\Setting::text('collections_arrivals_text') }}</p>
          <a class="btn-gold magnetic" href="{{ route('sarees') }}">{{ App\Models\Setting::text('collections_view_all_cta') }}
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </div>

        @foreach($newArrivals as $i => $p)
        @include('partials.product-card', ['p' => $p, 'd' => 0.08 + $i * 0.08])
        @endforeach
      </div>
    </div>
  </section>
</main>
@endsection
