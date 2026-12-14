@extends('layouts.app')

@section('title', 'Create an Account' . App\Models\Setting::text('seo_title_suffix'))
@section('meta_robots', 'noindex, follow')

@section('page_hero')
<section class="page-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal"><a href="{{ route('home') }}">Home</a><span>/</span>Sign Up</div>
    <h1 class="reveal" style="--d:.1s">Join Sringaar</h1>
    <p class="reveal" style="--d:.2s">Create an account for faster checkout and order updates.</p>
  </div>
</section>
@endsection

@section('content')
<main>
  <section class="auth-sec">
    <div class="wrap">
      <div class="auth-card reveal">
        <div class="auth-tabs">
          <a class="auth-tab" href="{{ route('login') }}">Login</a>
          <span class="auth-tab active">Sign Up</span>
        </div>

        @if($errors->any())
        <p class="sum-note" style="color:#e08080;margin-bottom:16px">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
          @csrf
          <div class="field">
            <label for="regName">Full Name</label>
            <input id="regName" name="name" type="text" placeholder="Ananya Sharma" value="{{ old('name') }}" required>
          </div>
          <div class="field">
            <label for="regEmail">Email</label>
            <input id="regEmail" name="email" type="email" placeholder="you@example.com" value="{{ old('email') }}" required>
          </div>
          <div class="field">
            <label for="regPhone">Phone (optional)</label>
            <input id="regPhone" name="phone" type="tel" placeholder="+91 ..." value="{{ old('phone') }}">
          </div>
          <div class="field">
            <label for="regPass">Password</label>
            <input id="regPass" name="password" type="password" placeholder="At least 8 characters" minlength="8" required>
          </div>
          <div class="field">
            <label for="regPassConfirm">Confirm Password</label>
            <input id="regPassConfirm" name="password_confirmation" type="password" placeholder="Repeat password" minlength="8" required>
          </div>
          <button class="btn-gold auth-btn" type="submit">CREATE ACCOUNT
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </button>
        </form>
      </div>
    </div>
  </section>
</main>
@endsection
