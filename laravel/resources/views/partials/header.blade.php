<header class="site-header">
  <div class="wrap">
    <nav class="main-nav" id="nav">
      <a href="{{ route('home') }}" @if(request()->routeIs('home')) class="active" @endif>Home</a>
      <a href="{{ route('sarees') }}" @if(request()->routeIs('sarees')) class="active" @endif>Shop</a>
      <div class="nav-drop">
        <button class="nav-drop-btn" type="button">{{ App\Models\Setting::text('header_category_label') }}
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="nav-drop-menu">
          @foreach(App\Models\Category::ordered()->get() as $cat)
          <a href="{{ route('sarees', ['cat' => $cat->slug]) }}">{{ $cat->name }}</a>
          @endforeach
        </div>
      </div>
      <div class="nav-drop">
        <button class="nav-drop-btn" type="button">{{ App\Models\Setting::text('header_collection_label') }}
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="nav-drop-menu nav-drop-menu-rich">
          @foreach(App\Models\CollectionBand::ordered()->get() as $band)
          <a href="{{ $band->link_url ?: route('collections') }}">{{ $band->title }}<span>{{ $band->description }}</span></a>
          @endforeach
        </div>
      </div>
      <a href="{{ route('about') }}" @if(request()->routeIs('about')) class="active" @endif>About Us</a>
      <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) class="active" @endif>Contact</a>
    </nav>

    <a class="brand" href="{{ route('home') }}">
      <img class="logo-img" src="{{ asset('img/logo.jpeg') }}" alt="Sringaar logo">
      <span class="brand-text"><span class="mark">Sringaar</span><span class="tag">{{ App\Models\Setting::text('brand_tagline') }}</span></span>
    </a>

    <div class="hdr-actions">
      <div class="region-wrap" id="regionSwitcher"></div>
      @if(request()->routeIs('home'))
      <div class="search">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.6" y2="16.6"/></svg>
        <input type="text" id="homeSearchInput" placeholder="{{ App\Models\Setting::text('header_search_placeholder') }}" aria-label="{{ App\Models\Setting::text('header_search_placeholder') }}">
        <div class="search-suggest" id="searchSuggest"></div>
      </div>
      @else
      <button class="icon-btn search-toggle" id="searchToggle" type="button" aria-label="Search">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.6" y2="16.6"/></svg>
      </button>
      @endif
      <span class="cart-wrap cart-hook" title="Cart">
        <svg class="icon-btn" viewBox="0 0 24 24"><path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6 5 2H2"/><circle cx="9" cy="20" r="1.2"/><circle cx="17" cy="20" r="1.2"/></svg>
        <span class="cart-badge">0</span>
      </span>
      <span class="cart-wrap" title="Wishlist">
        <svg class="icon-btn" viewBox="0 0 24 24"><title>Wishlist</title><path d="M20.8 8.6c0 5-8.8 10-8.8 10s-8.8-5-8.8-10a4.6 4.6 0 0 1 8.8-2 4.6 4.6 0 0 1 8.8 2Z"/></svg>
        <span class="cart-badge wish-badge">0</span>
      </span>
      @if(auth()->check())
      <a class="cart-wrap" href="{{ route('account') }}" title="Account">
        <svg class="icon-btn" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><title>Account</title><path d="M4 21v-2a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <span class="cart-badge auth-badge">✓</span>
      </a>
      @else
      <a class="cart-wrap" href="{{ route('login') }}" title="Account">
        <svg class="icon-btn" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><title>Account</title><path d="M4 21v-2a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </a>
      @endif
      <div class="hdr-socials">
        <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M14 8h3V4.5h-3c-2.2 0-4 1.8-4 4V11H7.5v3.5H10V21h3.5v-6.5h3l.5-3.5h-3.5V8.7c0-.4.3-.7.5-.7Z"/></svg></a>
        <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/></svg></a>
      </div>
      <button class="burger" id="burger" aria-label="Menu"><span></span><span></span><span></span></button>
    </div>

    @if(!request()->routeIs('home'))
    <div class="search-panel" id="searchPanel">
      <div class="wrap">
        <div class="search">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.6" y2="16.6"/></svg>
          <input type="text" placeholder="{{ App\Models\Setting::text('header_search_placeholder') }}" aria-label="{{ App\Models\Setting::text('header_search_placeholder') }}">
          <div class="search-suggest" id="searchSuggest"></div>
        </div>
      </div>
    </div>
    @endif
  </div>
</header>
