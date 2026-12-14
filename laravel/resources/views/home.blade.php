@extends('layouts.app')

@section('title', App\Models\Setting::text('seo_title_home'))
@section('meta_description', App\Models\Setting::text('seo_desc_home'))

@section('page_hero')
@push('head')
{{-- The hero image is painted via a CSS background, which the browser cannot
     prioritise on its own. Preloading the first slide lets the LCP image start
     downloading while the stylesheet is still being parsed. --}}
@if($slides->first()?->image)
<link rel="preload" as="image" href="{{ $slides->first()->image }}" fetchpriority="high">
@endif
<script>window.SR_HERO_LABELS = @json($slides->map(fn ($s) => nl2br(e($s->label))));</script>
@endpush
<!-- ============ HEADER + HERO ============ -->
<section class="hero" id="home">
  <div class="hero-media" id="heroMedia" aria-hidden="true">
    @foreach($slides as $i => $slide)
    <div class="slide {{ $i === 0 ? 'is-active' : '' }}" style="background-image:url('{{ $slide->image }}')"></div>
    @endforeach
  </div>
  <div class="hero-scrim" aria-hidden="true"></div>
  <canvas id="dust" aria-hidden="true"></canvas>

  @include('partials.header')

  <div class="hero-body">
    <div class="wrap">
      <div class="hero-copy" id="heroCopy">
        <div class="eyebrow">{{ App\Models\Setting::text('home_eyebrow') }}</div>
        <h1 id="heroTitle">{!! App\Models\Setting::text('home_hero_title') !!}</h1>
        <p>{{ App\Models\Setting::text('home_hero_text') }}</p>
        <a class="btn-gold magnetic" href="{{ route('collections') }}">{{ App\Models\Setting::text('home_hero_cta') }}
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
      </div>
    </div>
  </div>

  <div class="hero-label" id="heroLabel">{!! $slides->first()?->label_html ?? 'Pure Silk<br>Kanjivaram' !!}</div>
  <button class="hero-arrow left" id="prevSlide" aria-label="Previous slide">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
  </button>
  <button class="hero-arrow right" id="nextSlide" aria-label="Next slide">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
  </button>
</section>
@endsection

@section('content')
{{-- Benefits row (one line per item: Title | Subtitle) --}}
@php($benefits = collect(preg_split('/\r?\n/', App\Models\Setting::text('home_benefits')))->filter(fn ($l) => trim($l) !== ''))
<section class="benefits">
  <div class="wrap">
    @foreach($benefits as $i => $line)
    @php($parts = array_map('trim', explode('|', $line, 2)))
    <div class="benefit reveal" style="--d:{{ number_format($i * 0.12, 2) }}s">
      @if($i === 0)
      <svg viewBox="0 0 24 24"><path d="M6 3h12l3 5-9 13L3 8Z"/><path d="M3 8h18M9 3l3 5 3-5M12 8l-3 13M12 8l3 13"/></svg>
      @elseif($i === 1)
      <svg viewBox="0 0 24 24"><rect x="1" y="7" width="14" height="10" rx="1"/><path d="M15 10h4l3 3v4h-7z"/><circle cx="6" cy="19" r="1.7"/><circle cx="18" cy="19" r="1.7"/></svg>
      @elseif($i === 2)
      <svg viewBox="0 0 24 24"><path d="M12 2 4 5v6c0 5 3.4 8.7 8 11 4.6-2.3 8-6 8-11V5Z"/><polyline points="8.5 12 11 14.5 15.5 9.5"/></svg>
      @else
      <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9 7.5h6M9 10h6M9 7.5c2.9 0 4.4 1.1 4.4 3.2 0 1.7-1.4 2.8-4 2.8h-.4l5 4.5"/></svg>
      @endif
      <div><b>{{ $parts[0] ?? '' }}</b><span>{{ $parts[1] ?? '' }}</span></div>
    </div>
    @endforeach
  </div>
</section>

<!-- ============ MARQUEE ============ -->
@php($marquee = collect(explode('✦', App\Models\Setting::text('home_marquee')))->map(fn ($s) => e(trim($s)))->filter()->implode(' <b>✦</b> '))
<section class="marquee reveal" aria-hidden="true">
  <div class="marquee-track">
    <span>{!! $marquee !!}</span>
    <span>{!! $marquee !!}</span>
  </div>
</section>

<!-- ============ CATEGORIES ============ -->
<section class="categories" id="categories">
  <svg class="deco deco-l" viewBox="0 0 200 300" stroke-width="1.2" aria-hidden="true">
    <path d="M30 295 C70 230 45 160 95 105 S150 55 175 25"/>
    <path d="M60 250 c-18-10-30-2-34 14 16 6 28 1 34-14Z"/>
    <path d="M78 180 c16-14 30-9 37 6-15 9-29 6-37-6Z"/>
    <circle cx="110" cy="88" r="7"/><circle cx="97" cy="76" r="7"/><circle cx="123" cy="76" r="7"/><circle cx="103" cy="63" r="7"/><circle cx="117" cy="63" r="7"/>
    <circle cx="168" cy="34" r="6"/><circle cx="157" cy="24" r="6"/><circle cx="179" cy="24" r="6"/><circle cx="162" cy="13" r="6"/><circle cx="174" cy="13" r="6"/>
    <path d="M130 140 c20 6 34 0 40-16-18-8-33-3-40 16Z"/>
  </svg>
  <svg class="deco deco-r" viewBox="0 0 200 300" stroke-width="1.2" aria-hidden="true">
    <path d="M30 295 C70 230 45 160 95 105 S150 55 175 25"/>
    <path d="M60 250 c-18-10-30-2-34 14 16 6 28 1 34-14Z"/>
    <path d="M78 180 c16-14 30-9 37 6-15 9-29 6-37-6Z"/>
    <circle cx="110" cy="88" r="7"/><circle cx="97" cy="76" r="7"/><circle cx="123" cy="76" r="7"/><circle cx="103" cy="63" r="7"/><circle cx="117" cy="63" r="7"/>
    <path d="M130 140 c20 6 34 0 40-16-18-8-33-3-40 16Z"/>
  </svg>

  <div class="wrap">
    <div class="sec-title reveal">
      <h2>{{ App\Models\Setting::text('home_cat_title') }}</h2>
      <p>{{ App\Models\Setting::text('home_cat_sub') }}</p>
    </div>
    <div class="cat-grid">
      @foreach($categories as $i => $c)
      <div class="cat reveal" style="--d:{{ 0.05 + $i * 0.08 }}s">
        <div class="cat-photo"><img src="{{ $c->image }}" alt="{{ $c->name }} saree" loading="lazy"></div>
        <h3>{{ $c->name }}</h3><a href="{{ route('sarees', ['cat' => $c->slug]) }}">View All →</a>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- ============ FEATURED ============ -->
<section class="featured" id="featured">
  <div class="wrap">
    <div class="feat-grid">
      <div class="feat-intro reveal">
        <div class="eyebrow">{{ App\Models\Setting::text('home_feat_eyebrow') }}</div>
        <h2>{{ App\Models\Setting::text('home_feat_title') }}</h2>
        <p>{{ App\Models\Setting::text('home_feat_text') }}</p>
        <a class="btn-gold magnetic" href="{{ route('sarees') }}">{{ App\Models\Setting::text('home_feat_cta') }}
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
      </div>

      @foreach($featured as $i => $p)
      @include('partials.product-card', ['p' => $p, 'd' => 0.08 + $i * 0.08])
      @endforeach
    </div>
  </div>
</section>

<!-- ============ STORY BANNER ============ -->
<section class="story-sec" id="story">
  <div class="story">
    <div class="story-fabric reveal" style="--d:.1s">
      <img id="fabricImg" src="{{ App\Models\Setting::text('home_story_image') }}" alt="Silk saree fabric close-up" loading="lazy">
    </div>
    <div class="story-copy reveal" style="--d:.25s">
      <img class="logo-img" src="{{ asset('img/logo.jpeg') }}" alt="Sringaar logo">
      <h3>{{ App\Models\Setting::text('home_story_title') }}</h3>
      <p>{{ App\Models\Setting::text('home_story_text') }}</p>
      <a class="btn-line magnetic" href="{{ route('about') }}">{{ App\Models\Setting::text('home_story_cta') }}
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </a>
    </div>
    <svg class="deco deco-r" viewBox="0 0 200 300" stroke-width="1.1" aria-hidden="true">
      <path d="M30 295 C70 230 45 160 95 105 S150 55 175 25"/>
      <path d="M60 250 c-18-10-30-2-34 14 16 6 28 1 34-14Z"/>
      <path d="M78 180 c16-14 30-9 37 6-15 9-29 6-37-6Z"/>
      <circle cx="110" cy="88" r="7"/><circle cx="97" cy="76" r="7"/><circle cx="123" cy="76" r="7"/><circle cx="103" cy="63" r="7"/><circle cx="117" cy="63" r="7"/>
      <path d="M130 140 c20 6 34 0 40-16-18-8-33-3-40 16Z"/>
    </svg>
  </div>
</section>
@endsection

@section('newsletter')
@endsection
