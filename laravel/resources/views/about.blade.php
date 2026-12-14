@extends('layouts.app')

@section('page_hero')
<!-- ============ PAGE HEADER ============ -->
<section class="page-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal"><a href="{{ route('home') }}">Home</a><span>/</span>About Us</div>
    <h1 class="reveal" style="--d:.1s">The House of Sringaar</h1>
    <p class="reveal" style="--d:.2s">A saree house built on looms, not factories — and on the hands that keep the craft alive.</p>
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
        <div class="about-media reveal"><img src="https://images.pexels.com/photos/7232399/pexels-photo-7232399.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="Silk threads on a handloom" loading="lazy"></div>
        <div class="about-copy reveal" style="--d:.15s">
          <div class="eyebrow">OUR STORY</div>
          <h2>Woven, Not Manufactured</h2>
          <p>Sringaar began at a single loom in Banaras with one belief: a saree should outlive trends. Every piece we offer is woven by hand &mdash; many take weeks, some take months &mdash; by weaver families whose craft goes back generations.</p>
          <p>We buy directly from the looms, pay fair prices, and ship across India with the same care the weavers put in. When you drape a Sringaar saree, you wear someone&rsquo;s patience, skill and pride.</p>
          <div class="stats">
            <div class="stat"><b>40+</b><span>Weaver families</span></div>
            <div class="stat"><b>12k</b><span>Happy customers</span></div>
            <div class="stat"><b>28</b><span>Years of craft</span></div>
          </div>
        </div>
      </div>
      <div class="value-grid">
        <div class="value-card reveal" style="--d:.05s">
          <div class="eyebrow">01</div>
          <h3>Authentic Weaves</h3>
          <p>Every saree is traced back to its loom and its weaver. No power-loom imitations, ever.</p>
        </div>
        <div class="value-card reveal" style="--d:.15s">
          <div class="eyebrow">02</div>
          <h3>Fair by Design</h3>
          <p>We partner directly with artisan families, so the hands that weave earn what they deserve.</p>
        </div>
        <div class="value-card reveal" style="--d:.25s">
          <div class="eyebrow">03</div>
          <h3>Made to Last</h3>
          <p>Silk, zari and time. Our sarees are heirlooms &mdash; designed to be passed down, not discarded.</p>
        </div>
      </div>
      <section class="story-sec about-band">
        <div class="story">
          <div class="story-fabric reveal"><img src="https://images.pexels.com/photos/34060812/pexels-photo-34060812.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Festive saree" loading="lazy"></div>
          <div class="story-copy reveal" style="--d:.2s">
            <img class="logo-img" src="{{ asset('img/logo.jpeg') }}" alt="Sringaar logo">
            <h3>Tradition Meets Timeless Beauty</h3>
            <p>That is not just our tagline &mdash; it is the test every saree must pass before it reaches you.</p>
            <a class="btn-line magnetic" href="{{ route('collections') }}">EXPLORE COLLECTIONS
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
          </div>
        </div>
      </section>
    </div>
  </section>
</main>
@endsection
