<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
@php
  $siteUrl  = rtrim(config('app.url'), '/');
  /*
   * Blade escapes *inline* @section('name', $value) content at capture time
   * (Illuminate\View\Concerns\ManagesLayouts::startSection calls e()). These
   * values therefore already carry their entity encoding and must be echoed
   * unescaped below — printing them with {{ }} would double-encode every
   * ampersand into &amp;amp;. The fallbacks come straight from the settings
   * table, so they are escaped here to keep exactly one round of encoding.
   */
  $pageTitle  = trim($__env->yieldContent('title')) !== '' ? trim($__env->yieldContent('title')) : e(App\Models\Setting::text('seo_title_home'));
  $pageDesc   = trim($__env->yieldContent('meta_description')) !== '' ? trim($__env->yieldContent('meta_description')) : e(App\Models\Setting::text('seo_desc_home'));
  $pageRobots = trim($__env->yieldContent('meta_robots')) !== '' ? trim($__env->yieldContent('meta_robots')) : e(App\Models\Setting::text('meta_robots'));
  $ogImage    = trim($__env->yieldContent('og_image')) !== '' ? trim($__env->yieldContent('og_image')) : e(App\Models\Setting::text('seo_og_image') ?: asset('img/logo.jpeg'));
  $ogType     = trim($__env->yieldContent('og_type')) !== '' ? trim($__env->yieldContent('og_type')) : 'website';
  /* Drop tracking parameters so shared/social links consolidate on one URL. */
  $canonicalQuery = collect(request()->query())
      ->except(['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'fbclid', 'gclid', 'mc_cid', 'mc_eid', 'ref'])
      ->all();
  $canonicalUrl = $siteUrl . request()->getPathInfo() . ($canonicalQuery ? '?' . http_build_query($canonicalQuery) : '');
@endphp
<title>{!! $pageTitle !!}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,500;1,600&family=Jost:wght@300;400;500;600&family=Hanken+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
<script>document.documentElement.classList.add('anim')</script>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/saree-map.css') }}">
<link rel="icon" type="image/jpeg" href="{{ asset('img/logo.jpeg') }}">
<link rel="apple-touch-icon" href="{{ asset('img/logo.jpeg') }}">
<meta name="theme-color" content="#0d0b0a">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta property="og:title" content="{!! $pageTitle !!}">
<meta property="og:description" content="{!! $pageDesc !!}">
<meta property="og:image" content="{!! $ogImage !!}">
<meta property="og:type" content="{!! $ogType !!}">
<meta name="twitter:card" content="summary_large_image">
<meta name="description" content="{!! $pageDesc !!}">
<meta name="author" content="{{ App\Models\Setting::text('site_author') }}">
<meta name="robots" content="{!! $pageRobots !!}">
<link rel="canonical" href="{{ $canonicalUrl }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:site_name" content="{{ App\Models\Setting::text('site_author') }}">
<meta property="og:locale" content="en_IN">
<meta name="twitter:title" content="{!! $pageTitle !!}">
<meta name="twitter:description" content="{!! $pageDesc !!}">
<meta name="twitter:image" content="{!! $ogImage !!}">
@if(App\Models\Setting::text('seo_twitter_handle'))
<meta name="twitter:site" content="{{ App\Models\Setting::text('seo_twitter_handle') }}">
<meta name="twitter:creator" content="{{ App\Models\Setting::text('seo_twitter_handle') }}">
@endif
<script type="application/ld+json">
@php
  /* Short brand name for the site-name / knowledge features; the long
     site_title stays on the <title> tag and social cards. */
  $brand       = App\Models\Setting::text('seo_brand') ?: App\Models\Setting::text('site_author');
  $siteTitle   = App\Models\Setting::text('site_title');
  $siteDesc    = App\Models\Setting::text('site_description');
  $siteLogo    = asset('img/logo.jpeg');
  $siteUrl     = rtrim(config('app.url'), '/');
  $contactMail = App\Models\Setting::text('seo_email');
  $contactPhone = App\Models\Setting::text('whatsapp_number');
  $address     = App\Models\Setting::text('contact_address');

  /* Store-wide return policy (Shop Google recommends declaring this once at
     the organization level rather than repeating it on every product). */
  $merchantReturnPolicy = [
    '@type'                => 'MerchantReturnPolicy',
    'applicableCountry'    => App\Models\Setting::text('seo_return_country') ?: 'IN',
    'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
    'merchantReturnDays'   => (int) App\Models\Setting::text('seo_return_days') ?: 7,
    'returnMethod'         => 'https://schema.org/ReturnByMail',
    'returnFees'           => 'https://schema.org/FreeReturn',
  ];

  $jsonLd = [
    '@context' => 'https://schema.org',
    '@graph'   => [
      [
        '@type'         => 'OnlineStore',
        '@id'           => $siteUrl . '#organization',
        'name'          => $brand,
        'alternateName' => $siteTitle,
        'url'           => $siteUrl,
        'logo'          => $siteLogo,
        'description'   => $siteDesc,
        'contactPoint'  => [
          '@type'       => 'ContactPoint',
          'email'       => $contactMail,
          'telephone'   => $contactPhone !== '' ? preg_replace('/\D/', '', $contactPhone) : null,
          'contactType' => 'customer service',
        ],
        'sameAs'        => array_values(array_filter([
          App\Models\Setting::text('social_instagram'),
          App\Models\Setting::text('social_facebook'),
        ])),
        'address'       => [
          '@type'           => 'PostalAddress',
          'streetAddress'   => $address,
          'addressLocality' => App\Models\Setting::text('seo_locality'),
          'addressRegion'   => App\Models\Setting::text('seo_region'),
          'addressCountry'  => App\Models\Setting::text('seo_country'),
        ],
        'priceRange'    => App\Models\Setting::text('seo_price_range'),
        'hasMerchantReturnPolicy' => $merchantReturnPolicy,
      ],
      [
        '@type'         => 'WebSite',
        '@id'           => $siteUrl . '#website',
        'url'           => $siteUrl,
        'name'          => $brand,
        'description'   => $siteDesc,
        'publisher'     => ['$ref' => $siteUrl . '#organization'],
        'inLanguage'    => 'en-IN',
      ],
    ],
  ];

  /* Mirror the page's visible breadcrumbs for search results. */
  $routeName = request()->route()?->getName();
  $crumbs    = [['Home', $siteUrl]];

  if ($routeName === 'sarees') {
      $crumbs[] = ['Sarees', $siteUrl . '/sarees'];
      $crumbCat = request('cat') ? App\Models\Category::where('slug', request('cat'))->first() : null;
      if ($crumbCat) {
          $crumbs[] = [$crumbCat->name, null];
      }
  } elseif ($routeName === 'collections') {
      $crumbs[] = ['Collections', null];
  } elseif ($routeName === 'about') {
      $crumbs[] = ['About Us', null];
  } elseif ($routeName === 'contact') {
      $crumbs[] = ['Contact', null];
  } elseif ($routeName === 'categories.list') {
      $crumbs[] = ['Categories', null];
  } elseif ($routeName === 'product.show' && isset($product)) {
      $crumbs[] = ['Sarees', $siteUrl . '/sarees'];
      if ($product->category) {
          $crumbs[] = [$product->category->name, $siteUrl . '/sarees?cat=' . $product->category->slug];
      }
      $crumbs[] = [$product->name, null];
  }

  if (count($crumbs) > 1) {
      $crumbItems = [];
      foreach ($crumbs as $i => $crumb) {
          $entry = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $crumb[0]];
          if ($crumb[1] !== null) {
              $entry['item'] = $crumb[1];
          }
          $crumbItems[] = $entry;
      }
      $jsonLd['@graph'][] = [
          '@type'           => 'BreadcrumbList',
          '@id'             => $canonicalUrl . '#breadcrumb',
          'itemListElement' => $crumbItems,
      ];
  }

  echo json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp
</script>
@stack('head')
<script>window.SRUpliftPct  = @json((float) App\Models\Setting::upliftPct());
window.SRUpliftShip = @json((float) App\Models\Setting::upliftShip());</script>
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
  <div class="ltag">{{ App\Models\Setting::text('brand_tagline') }}</div>
  <div class="lbar"><i></i></div>
</div>
@else
{{-- ANNOUNCEMENT BAR --}}
<div class="announce" id="announceBar">
  <div class="wrap announce-inner">
    <span>&#10022; {{ App\Models\Setting::text('announce_text') }} &#10022;</span>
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
      <a href="{{ route('sarees') }}" @if(request()->routeIs('sarees') || request()->routeIs('category')) class="active" @elseif(request()->routeIs('collections')) class="active" @endif>Shop</a>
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
      <div class="eyebrow">{{ App\Models\Setting::text('news_eyebrow') }}</div>
      <h2>{{ App\Models\Setting::text('news_title') }}</h2>
      <p>{!! App\Models\Setting::text('news_text') !!}</p>
    </div>
    <form class="news-big" id="newsBandForm">
      <input type="email" placeholder="Your email address" aria-label="Email address" required>
      <button type="submit" class="btn-gold">{{ App\Models\Setting::text('news_button') }}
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
  $waNumber  = preg_replace('/\D/', '', App\Models\Setting::text('whatsapp_number'));
  $waMessage = urlencode(App\Models\Setting::text('whatsapp_message'));
@endphp
<a class="wa-float" id="waFloat" href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <svg viewBox="0 0 24 24"><path d="M20 12a8 8 0 0 1-11.9 7L4 20l1.1-3.9A8 8 0 1 1 20 12Z"/><path d="M9 9.5c.5 3 2.5 5 5.5 5.5l1-1.5 2 1c-.5 1.5-2 2-3.5 1.5-3-1-5.5-3.5-6.5-6.5C8 8.5 8.5 7 10 6.5l1 2Z"/></svg>
</a>

<div class="toast" id="toast"></div>

{{-- Server-rendered catalog for the frontend (same shape as the old products.js PRODUCTS) --}}
@stack('uplift')
@php
  // Admin preview: merge the unsaved form data into the catalog so script.js
  // renders the product page exactly as it will look once saved.
  $srCatalog = App\Models\Product::with('category', 'images')->where('status', 1)->orderBy('id')->get()->map->toCatalog();
  if (!empty($preview)) {
      $srCatalog = $srCatalog
          ->filter(fn ($p) => $p['id'] !== $preview['entry']['id'])
          ->values()
          ->push($preview['entry']);
  }
@endphp
<script>window.SR_CATALOG_DATA = @json($srCatalog);</script>
<script>window.SR_CATEGORY_DATA = @json(App\Models\Category::ordered()->get()->map(fn ($c) => ['name' => $c->name, 'slug' => $c->slug, 'image' => $c->image]));</script>
{{-- Editable storefront copy for the front-end bundle (see config/site_content.php "js") --}}
<script>window.SR_CONTENT = @json(collect(config('site_content.js'))->mapWithKeys(fn ($k) => [$k => App\Models\Setting::text($k)]));</script>
<script src="{{ asset('js/catalog.js') }}"></script>
<script src="{{ asset('js/currency.js') }}" defer></script>
<script src="{{ asset('js/script.js') }}" defer></script>
</body>
</html>
