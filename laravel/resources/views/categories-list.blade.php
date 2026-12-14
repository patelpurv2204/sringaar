@extends('layouts.app')

@section('title', App\Models\Setting::text('seo_title_categories'))
@section('meta_description', App\Models\Setting::text('seo_desc_categories'))

@section('page_hero')
<section class="page-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal"><a href="{{ route('home') }}">Home</a><span>/</span>Categories</div>
    <h1 class="reveal" style="--d:.1s">Shop by Category</h1>
    <p class="reveal" style="--d:.2s">Browse our handcrafted sarees by weave, region and occasion.</p>
  </div>
</section>
@endsection

@section('content')
<main>
  <section class="cat-grid-sec">
    <div class="wrap">
      <div class="cat-grid reveal">
        @foreach($categories as $i => $c)
        <a class="cat-card" href="{{ route('sarees', ['cat' => $c->slug]) }}" style="--d:{{ 0.05 + $i * 0.05 }}s">
          @if($c->image)
          <div class="cat-card-img"><img src="{{ $c->image }}" alt="{{ $c->name }}" loading="lazy"></div>
          @endif
          <div class="cat-card-body">
            <div class="cat-card-name">{{ $c->name }}</div>
            @if($c->heading)
            <div class="cat-card-head">{{ $c->heading }}</div>
            @endif
            <div class="cat-card-count">{{ $c->products->count() }} sarees</div>
          </div>
        </a>
        @endforeach
      </div>
    </div>
  </section>
</main>
@endsection
