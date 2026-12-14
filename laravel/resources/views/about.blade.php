@extends('layouts.app')

@section('title', App\Models\Setting::text('seo_title_about'))
@section('meta_description', App\Models\Setting::text('seo_desc_about'))

@section('page_hero')
<!-- ============ PAGE HEADER ============ -->
<section class="page-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal"><a href="{{ route('home') }}">Home</a><span>/</span>About Us</div>
    <h1 class="reveal" style="--d:.1s">{{ App\Models\Setting::text('about_title') }}</h1>
    <p class="reveal" style="--d:.2s">{{ App\Models\Setting::text('about_subtitle') }}</p>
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
  <section class="about-sec">
    <div class="wrap">
      <div class="about-grid">
        <div class="about-media reveal"><img src="{{ App\Models\Setting::text('about_story_image') }}" alt="{{ App\Models\Setting::text('about_story_image_alt') }}" loading="lazy"></div>
        @php($stats = collect(preg_split('/\r?\n/', App\Models\Setting::text('about_stats')))->filter(fn ($l) => trim($l) !== ''))
        <div class="about-copy reveal" style="--d:.15s">
          <div class="eyebrow">{{ App\Models\Setting::text('about_story_eyebrow') }}</div>
          <h2>{{ App\Models\Setting::text('about_story_title') }}</h2>
          <p>{{ App\Models\Setting::text('about_story_p1') }}</p>
          <p>{{ App\Models\Setting::text('about_story_p2') }}</p>
          <div class="stats">
            @foreach($stats as $line)
            @php($parts = array_map('trim', explode('|', $line, 2)))
            <div class="stat"><b>{{ $parts[0] ?? '' }}</b><span>{{ $parts[1] ?? '' }}</span></div>
            @endforeach
          </div>
        </div>
      </div>
      @php($values = collect(preg_split('/\r?\n/', App\Models\Setting::text('about_values')))->filter(fn ($l) => trim($l) !== ''))
      <div class="value-grid">
        @foreach($values as $i => $line)
        @php($parts = array_map('trim', explode('|', $line, 2)))
        <div class="value-card reveal" style="--d:{{ number_format(0.05 + $i * 0.1, 2) }}s">
          <div class="eyebrow">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</div>
          <h3>{{ $parts[0] ?? '' }}</h3>
          <p>{{ $parts[1] ?? '' }}</p>
        </div>
        @endforeach
      </div>
      <section class="story-sec about-band">
        <div class="story">
          <div class="story-fabric reveal"><img src="{{ App\Models\Setting::text('about_band_image') }}" alt="{{ App\Models\Setting::text('about_band_image_alt') }}" loading="lazy"></div>
          <div class="story-copy reveal" style="--d:.2s">
            <img class="logo-img" src="{{ asset('img/logo.jpeg') }}" alt="Sringaar logo">
            <h3>{{ App\Models\Setting::text('about_band_title') }}</h3>
            <p>{{ App\Models\Setting::text('about_band_text') }}</p>
            <a class="btn-line magnetic" href="{{ route('collections') }}">{{ App\Models\Setting::text('about_band_cta') }}
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
          </div>
        </div>
      </section>
    </div>
  </section>
</main>
@endsection
