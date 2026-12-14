@extends('layouts.app')

@section('title', ($product->page_title ?: $product->name) . App\Models\Setting::text('seo_title_suffix'))
@section('meta_description', $product->blurb ?: $product->description)
@section('og_type', 'product')
@section('og_image', $product->image)

@php
  use App\Models\Setting;

  /* Every image we know about, for the gallery and for search. */
  $pdMain   = $product->large ?: $product->image;
  $pdThumbs = collect([$pdMain, $product->image, $product->img2])
      ->merge($product->images->pluck('image'))
      ->filter()->unique()->values();
  $pdImages = $pdThumbs->all();

  $seoBase  = rtrim(config('app.url'), '/');
  $seoPrice = (float) $product->price;
  $inStock  = ((int) $product->quantity) > 0;

  $merchantReturnPolicy = [
      '@type'                => 'MerchantReturnPolicy',
      'applicableCountry'    => Setting::text('seo_return_country') ?: 'IN',
      'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
      'merchantReturnDays'   => (int) Setting::text('seo_return_days') ?: 7,
      'returnMethod'         => 'https://schema.org/ReturnByMail',
      'returnFees'           => 'https://schema.org/FreeReturn',
  ];

  $productSchema = [
      '@context'    => 'https://schema.org',
      '@type'       => 'Product',
      'name'        => $product->name,
      'sku'         => $product->sku,
      'description' => $product->blurb ?: $product->description,
      'image'       => $pdImages,
      'brand'       => ['@type' => 'Brand', 'name' => Setting::text('seo_brand')],
      'material'    => $product->fabric,
      'offers'      => [
          '@type'         => 'Offer',
          /* Built from the same base as <link rel="canonical"> rather than
             route(), so the marked-up URL always matches the canonical one
             whatever host the request arrived on. */
          'url'           => $seoBase . '/product/' . urlencode($product->sku),
          'price'         => $seoPrice,
          'priceCurrency' => 'INR',
          'availability'  => $inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
          'itemCondition' => 'https://schema.org/NewCondition',
          'seller'        => ['@id' => $seoBase . '#organization'],
          'shippingDetails' => [
              '@type'               => 'OfferShippingDetails',
              'shippingRate'        => [
                  '@type'    => 'MonetaryAmount',
                  'value'    => (float) Setting::text('seo_shipping_rate'),
                  'currency' => 'INR',
              ],
              'shippingDestination' => [
                  '@type'          => 'DefinedRegion',
                  'addressCountry' => Setting::text('seo_shipping_country') ?: 'IN',
              ],
              'deliveryTime'        => [
                  '@type'        => 'ShippingDeliveryTime',
                  'handlingTime' => [
                      '@type'    => 'QuantitativeValue',
                      'minValue' => 0,
                      'maxValue' => (int) Setting::text('seo_shipping_handling_days') ?: 1,
                      'unitCode' => 'DAY',
                  ],
                  'transitTime'  => [
                      '@type'    => 'QuantitativeValue',
                      'minValue' => (int) Setting::text('seo_shipping_transit_min') ?: 2,
                      'maxValue' => (int) Setting::text('seo_shipping_transit_max') ?: 5,
                      'unitCode' => 'DAY',
                  ],
              ],
          ],
          'hasMerchantReturnPolicy' => $merchantReturnPolicy,
      ],
  ];

  /*
   * Ratings are emitted only when the setting is on AND the page actually shows a
   * review count. Google requires that marked-up ratings come from genuine,
   * visible customer reviews about this specific product — see the note in
   * Admin > Site Content > SEO.
   */
  if (Setting::text('seo_rating_schema') === '1' && (int) $product->reviews > 0) {
      $productSchema['aggregateRating'] = [
          '@type'       => 'AggregateRating',
          'ratingValue' => (float) $product->rating,
          'reviewCount' => (int) $product->reviews,
          'bestRating'  => 5,
          'worstRating' => 1,
      ];
  }
@endphp

@push('head')
<script>
  window.SR_PRODUCT_ID = @js($product->sku);
</script>
<script type="application/ld+json">{!! json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('page_hero')
<!-- ============ PAGE HEADER ============ -->
<section class="page-hero pd-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal">
      <a href="{{ route('home') }}">Home</a><span>/</span>
      <a href="{{ route('sarees') }}">Shop</a>
      @if($product->category)
      <span>/</span><a href="{{ route('sarees', ['cat' => $product->category->slug]) }}">{{ $product->category->name }}</a>
      @endif
      <span>/</span><em id="crumbName">{{ $product->name }}</em>
    </div>
  </div>
</section>

@if(!empty($preview))
<!-- ============ ADMIN PREVIEW NOTICE (unsaved form data) ============ -->
<div class="preview-banner" style="background:#15120f;border-bottom:1px solid rgba(214,182,86,.45);color:#efe4c6;padding:11px 16px;text-align:center;font-size:14px">
  <span style="display:inline-flex;gap:12px;justify-content:center;align-items:center;flex-wrap:wrap">
    <b style="letter-spacing:.16em;font-size:11.5px;background:rgba(214,182,86,.16);border:1px solid rgba(214,182,86,.5);color:#e7c877;padding:3px 9px;border-radius:3px">PREVIEW</b>
    <span>Showing your unsaved changes — nothing has been saved yet.</span>
    <a href="{{ $preview['back'] }}" style="color:#e7c877;text-decoration:underline">&larr; Back to editor</a>
  </span>
</div>
@endif
@endsection

@section('content')
<main>
  {{-- Rendered server-side so the product name, price, description and specs are
       in the source HTML — script.js only adds the interactive behaviour. --}}
  <section class="pd-sec">
    <div class="wrap pd-grid in-view" id="pdWrap">
      <div class="pd-gallery reveal in">
        <div class="pd-main" id="pdMain">
          <img id="pdImg" class="zoom-origin" src="{{ $pdMain }}" alt="{{ $product->name }}" width="800" height="1000" fetchpriority="high" decoding="async">
          <span class="pd-zoom-hint">{{ Setting::text('pdp_zoom_hint') }}</span>
        </div>
        <div class="pd-thumbs" id="pdThumbs">
          @foreach($pdThumbs as $i => $thumb)
          <button class="{{ $i === 0 ? 'on' : '' }}" data-src="{{ $thumb }}"><img src="{{ $thumb }}" alt="{{ $product->name }} — view {{ $i + 1 }}" width="120" height="150" loading="lazy" decoding="async"></button>
          @endforeach
        </div>
      </div>
      <div class="pd-info">
        @if($product->category)
        <div class="eyebrow">{{ strtoupper($product->category->name) }} {{ Setting::text('pdp_collection_suffix') }}</div>
        @endif
        <h1 class="pd-name">{{ $product->name }}</h1>
        <div class="rating pd-rating"><span class="stars">{{ str_repeat('★', (int) $product->rating) }}{{ str_repeat('☆', max(0, 5 - (int) $product->rating)) }}</span> ({{ (int) $product->reviews }} {{ Setting::text('pdp_reviews_suffix') }})</div>
        <div class="pd-price" data-price="{{ $product->price }}">&#8377; {{ number_format((float) $product->price) }}</div>
        <p class="pd-desc">{{ $product->description }}</p>
        <div class="pd-actions">
          <button class="btn-gold" id="buyNow">{{ Setting::text('pdp_buy_now') }}
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </button>
          <button class="btn-line pd-add" id="pdAdd">{{ Setting::text('pdp_add_to_cart') }}</button>
          <button class="sg-link" id="sgOpen" type="button">{{ Setting::text('pdp_size_guide_link') }}</button>
        </div>
        <div class="pd-trust">
          @foreach(collect(preg_split('/\r?\n/', Setting::text('pdp_trust')))->filter(fn ($l) => trim($l) !== '') as $trust)
          <span>&#10003; {{ trim($trust) }}</span>
          @endforeach
        </div>
        <dl class="pd-specs">
          <div><dt>{{ Setting::text('pdp_spec_fabric') }}</dt><dd>{{ $product->fabric }}</dd></div>
          <div><dt>{{ Setting::text('pdp_spec_weave') }}</dt><dd>{{ $product->weave }}</dd></div>
          <div><dt>{{ Setting::text('pdp_spec_length') }}</dt><dd>{{ $product->length }}</dd></div>
          <div><dt>{{ Setting::text('pdp_spec_care') }}</dt><dd>{{ $product->care }}</dd></div>
        </dl>
      </div>
    </div>
    <div class="wrap" id="pdMissing" hidden>
      <p class="no-results">{{ Setting::text('pdp_not_found') }} <a href="{{ route('sarees') }}" style="color:var(--gold-2)">{{ Setting::text('pdp_not_found_cta') }}</a></p>
    </div>
  </section>

  <section class="pd-related">
    <div class="wrap">
      <div class="sec-title reveal sec-title-dark">
        <h2>{{ Setting::text('pdp_related_title') }}</h2>
      </div>
      <div class="prod-grid" id="relatedGrid">
        @foreach($related as $i => $p)
        @include('partials.product-card', ['p' => $p, 'd' => 0.06 + $i * 0.06])
        @endforeach
      </div>
    </div>
  </section>
</main>
@endsection
