@extends('layouts.app')

@section('page_hero')
<section class="page-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal"><a href="{{ route('home') }}">Home</a><span>/</span><a href="{{ route('categories.list') }}">Categories</a><span>/</span>{{ $category->name }}</div>
    <h1 class="reveal" style="--d:.1s">{{ $category->heading ?: $category->name }}</h1>
    <p class="reveal" style="--d:.2s">{{ $category->description ?: ($category->products->count() . ' sarees in this collection') }}</p>
  </div>
  @if($category->image)
  <img class="category-hero-img" src="{{ $category->image }}" alt="{{ $category->name }}">
  @endif
</section>
@endsection

@section('content')
<main>
  <section class="shop-sec">
    <div class="wrap">
      <div class="filter-bar reveal" style="margin-bottom:8px">
        <a class="chip {{ request()->routeIs('categories.list') ? 'on' : '' }}" href="{{ route('categories.list') }}">All Categories</a>
        @foreach($relatedCategories as $c)
        <a class="chip {{ request()->routeIs('category') && request('slug') === $c->slug ? 'on' : '' }}" href="{{ route('category', ['slug' => $c->slug]) }}">{{ $c->name }}</a>
        @endforeach
      </div>

      <div class="cat-header reveal" style="margin-bottom:24px">
        <div>
          @if($category->image)
          <img src="{{ $category->image }}" alt="{{ $category->name }}" class="cat-page-image">
          @endif
          <h2 style="margin-top:14px;color:#241d16;font-size:26px;font-weight:600;letter-spacing:.3px">{{ $category->heading ?: $category->name }}</h2>
          @if($category->full_description)
          <p style="color:#8b8071;font-size:14px;line-height:1.6;margin-top:8px;max-width:640px">{{ $category->full_description }}</p>
          @endif
        </div>
        <div style="text-align:right">
          <div style="font-size:32px;font-weight:700;color:#241d16">{{ $products->count() }}</div>
          <div class="muted" style="font-size:12px;color:#8b8071">sarees</div>
        </div>
      </div>

      @if($products->isEmpty())
      <div class="no-results reveal" style="text-align:center;padding:40px 0">
        <p style="color:#8b8071;font-size:15px">No sarees in this category yet.</p>
        <a class="btn-gold" href="{{ route('sarees') }}" style="display:inline-block;margin-top:12px">BROWSE ALL SAREES</a>
      </div>
      @else
      <div class="prod-grid">
        @foreach($products as $i => $p)
        @include('partials.product-card', ['p' => $p, 'd' => 0.05 + $i * 0.05])
        @endforeach
      </div>
      @endif
    </div>
  </section>
</main>
@endsection
