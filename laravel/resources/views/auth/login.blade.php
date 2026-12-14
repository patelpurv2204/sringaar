@extends('layouts.app')

@section('page_hero')
<section class="page-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal"><a href="{{ route('home') }}">Home</a><span>/</span>Login</div>
    <h1 class="reveal" style="--d:.1s">Welcome Back</h1>
    <p class="reveal" style="--d:.2s">Sign in to your Sringaar account.</p>
  </div>
</section>
@endsection

@section('content')
<main>
  <section class="auth-sec">
    <div class="wrap">
      <div class="auth-card reveal">
        <div class="auth-tabs">
          <span class="auth-tab active">Login</span>
          <a class="auth-tab" href="{{ route('register') }}">Sign Up</a>
        </div>

        @if($errors->any())
        <p class="sum-note" style="color:#e08080;margin-bottom:16px">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
          @csrf
          <div class="field">
            <label for="loginEmail">Email</label>
            <input id="loginEmail" name="email" type="email" placeholder="you@example.com" value="{{ old('email') }}" required>
          </div>
          <div class="field">
            <label for="loginPass">Password</label>
            <input id="loginPass" name="password" type="password" placeholder="••••••••" required>
          </div>
          <label class="auth-remember">
            <input type="checkbox" name="remember" value="1"> Remember me
          </label>
          <button class="btn-gold auth-btn" type="submit">SIGN IN
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </button>
        </form>
      </div>
    </div>
  </section>
</main>
@endsection
