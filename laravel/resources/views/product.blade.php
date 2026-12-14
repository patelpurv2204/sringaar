@extends('layouts.app')

@section('title', $product->name . ' — Sringaar')
@section('og_title', $product->name . ' — Sringaar')
@section('og_description', $product->blurb)

@push('head')
<script>
  window.SR_PRODUCT_ID = @js($product->sku);
</script>
@endpush

@section('page_hero')
<!-- ============ PAGE HEADER ============ -->
<section class="page-hero pd-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal"><a href="{{ route('home') }}">Home</a><span>/</span><a href="{{ route('sarees') }}">Shop</a><span>/</span><em id="crumbName">{{ $product->name }}</em></div>
  </div>
</section>
@endsection

@section('content')
<main>
  <section class="pd-sec">
    <div class="wrap pd-grid" id="pdWrap">
      {{-- Filled by script.js from the catalog (uses window.SR_PRODUCT_ID) --}}
    </div>
    <div class="wrap" id="pdMissing" hidden>
      <p class="no-results">We couldn't find that saree. <a href="{{ route('sarees') }}" style="color:var(--gold-2)">Browse all sarees →</a></p>
    </div>
  </section>

  <section class="pd-related">
    <div class="wrap">
      <div class="sec-title reveal sec-title-dark">
        <h2>You May Also Love</h2>
      </div>
      <div class="prod-grid" id="relatedGrid"></div>
    </div>
  </section>
</main>
@endsection
