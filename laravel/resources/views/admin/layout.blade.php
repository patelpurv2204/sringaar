<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>@yield('title', 'Dashboard') — Sringaar Admin</title>
<link rel="icon" type="image/jpeg" href="{{ asset('img/logo.jpeg') }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<aside class="side">
  <a class="side-brand" href="{{ route('admin.dashboard') }}">
    <img src="{{ asset('img/logo.jpeg') }}" alt="">
    <span>Sringaar<em>Admin</em></span>
  </a>

  <nav class="side-nav">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">
      <i>◧</i> Dashboard</a>
    <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'on' : '' }}">
      <i>◨</i> Products <b>{{ \App\Models\Product::count() }}</b></a>
    <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'on' : '' }}">
      <i>▥</i> Orders <b>{{ \App\Models\Order::where('status', 'pending')->count() }}</b></a>
    <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'on' : '' }}">
      <i>▤</i> Categories</a>
    <a href="{{ route('admin.hero-slides.index') }}" class="{{ request()->routeIs('admin.hero-slides.*') ? 'on' : '' }}">
      <i>🖼</i> Hero Slides</a>
    <a href="{{ route('admin.collection-bands.index') }}" class="{{ request()->routeIs('admin.collection-bands.*') ? 'on' : '' }}">
      <i>▣</i> Collection Bands</a>
    <a href="{{ route('admin.content.index') }}" class="{{ request()->routeIs('admin.content.*') ? 'on' : '' }}">
      <i>✎</i> Site Content</a>
    <a href="{{ route('admin.razorpay') }}" class="{{ request()->routeIs('admin.razorpay') ? 'on' : '' }}">
      <i>Ρ</i> Razorpay</a>
    <a href="{{ route('admin.notifications') }}" class="{{ request()->routeIs('admin.notifications') ? 'on' : '' }}">
      <i>✉</i> Notifications</a>
  </nav>

  <div class="side-foot">
    <a href="{{ route('home') }}" target="_blank" rel="noopener">View site ↗</a>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="linklike">Log out ({{ auth()->user()->name }})</button>
    </form>
  </div>
</aside>

<main class="main">
  @if(session('admin_ok'))
    <div class="flash ok">{{ session('admin_ok') }}</div>
  @endif
  @if($errors->any())
    <div class="flash err">
      <ul>
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
      </ul>
    </div>
  @endif

  @yield('content')
</main>
</body>
</html>
