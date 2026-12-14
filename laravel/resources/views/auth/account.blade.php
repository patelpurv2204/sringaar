@extends('layouts.app')

@section('page_hero')
<section class="page-hero">
  @include('partials.header')
  <div class="wrap page-hero-inner">
    <div class="crumbs reveal"><a href="{{ route('home') }}">Home</a><span>/</span>My Account</div>
    <h1 class="reveal" style="--d:.1s">My Account</h1>
    <p class="reveal" style="--d:.2s">Manage your profile and settings.</p>
  </div>
</section>
@endsection

@section('content')
<main>
  <section class="auth-sec">
    <div class="wrap">

      <div class="account-grid">
        <div class="auth-card reveal">
          <div class="eyebrow">PROFILE</div>
          <h2 style="margin-bottom:22px">Your Details</h2>

          @if($errors->any() && $errors->hasAny(['name','email','phone']))
          <p class="sum-note" style="color:#e08080;margin-bottom:16px">{{ $errors->first() }}</p>
          @endif

          <form method="POST" action="{{ route('account.profile') }}">
            @csrf
            <div class="field">
              <label for="accName">Full Name</label>
              <input id="accName" name="name" type="text" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="field">
              <label for="accEmail">Email</label>
              <input id="accEmail" name="email" type="email" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="field">
              <label for="accPhone">Phone</label>
              <input id="accPhone" name="phone" type="tel" placeholder="+91 ..." value="{{ old('phone', $user->phone) }}">
            </div>
            <button class="btn-gold auth-btn" type="submit">SAVE CHANGES</button>
          </form>
        </div>

        <div class="auth-card reveal" style="--d:.1s">
          <div class="eyebrow">SECURITY</div>
          <h2 style="margin-bottom:22px">Change Password</h2>

          @if($errors->any() && $errors->hasAny(['current_password','password']))
          <p class="sum-note" style="color:#e08080;margin-bottom:16px">{{ $errors->first() }}</p>
          @endif

          <form method="POST" action="{{ route('account.password') }}">
            @csrf
            <div class="field">
              <label for="accCurPass">Current Password</label>
              <input id="accCurPass" name="current_password" type="password" required>
            </div>
            <div class="field">
              <label for="accNewPass">New Password</label>
              <input id="accNewPass" name="password" type="password" minlength="8" required>
            </div>
            <div class="field">
              <label for="accNewPassConfirm">Confirm New Password</label>
              <input id="accNewPassConfirm" name="password_confirmation" type="password" minlength="8" required>
            </div>
            <button class="btn-gold auth-btn" type="submit">UPDATE PASSWORD</button>
          </form>

          <form method="POST" action="{{ route('logout') }}" style="margin-top:26px">
            @csrf
            <a href="#" class="auth-logout" onclick="this.closest('form').submit(); return false;">Sign out</a>
          </form>
        </div>
      </div>
    </div>
  </section>
</main>
@endsection
