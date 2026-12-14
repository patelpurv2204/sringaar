@extends('admin.layout')

@section('title', 'Razorpay payment settings')

@section('content')
<h1>Razorpay payment settings</h1>
<p>
  Paste your Razorpay <b>Key Id</b> and <b>Key Secret</b> here to accept online payments
  (UPI / Card / NetBanking) on the checkout page. Get them from the
  <a href="https://dashboard.razorpay.com/app/keys" target="_blank" rel="noopener">Razorpay Dashboard → API Keys</a>.
  Use <code>rzp_test_…</code> keys to try payments in test mode first — switch to
  <code>rzp_live_…</code> keys when you go live. Changes take effect immediately.
</p>

<p class="calc" style="margin-bottom:18px">
  Status:
  @if($configured)
    <b style="color:#0a7a2f">✔ Configured</b> — Key Id <code>{{ $keyId }}</code>,
    secret {{ $hasSecret ? 'stored' : 'missing' }}.
  @else
    <b style="color:#a02020">✖ Not configured</b> — checkout online payment is unavailable until both keys are set.
  @endif
</p>

<form method="POST" action="{{ route('admin.razorpay.update') }}" novalidate>
  @csrf

  <div class="field">
    <label for="razorpay_key_id">Key Id</label>
    <div class="field-row">
      <input id="razorpay_key_id"
             name="razorpay_key_id"
             type="text"
             placeholder="rzp_test_xxxxxxxxxxxxxx"
             value="{{ $keyId }}"
             autocomplete="off"
             spellcheck="false">
    </div>
    <p class="err" style="color:#666">Leave blank to keep the current value. Format: <code>rzp_test_…</code> or <code>rzp_live_…</code>.</p>
    @error('razorpay_key_id')
    <p class="err">{{ $message }}</p>
    @enderror
  </div>

  <div class="field">
    <label for="razorpay_secret">Key Secret</label>
    <div class="field-row">
      <input id="razorpay_secret"
             name="razorpay_secret"
             type="password"
             placeholder="{{ $hasSecret ? '•••••••• (stored — leave blank to keep)' : 'Your Razorpay Key Secret' }}"
             autocomplete="new-password"
             spellcheck="false">
    </div>
    <p class="err" style="color:#666">Leave blank to keep the stored secret. Never share this — it signs every payment.</p>
    @error('razorpay_secret')
    <p class="err">{{ $message }}</p>
    @enderror
  </div>

  <div class="field">
    <label style="display:flex;align-items:center;gap:10px">
      <input type="checkbox"
             name="razorpay_enabled"
             value="1"
             @checked($enabled)
             style="width:18px;height:18px">
      Show “Online Payment (Razorpay)” on the checkout page
    </label>
    <p class="err" style="color:#666">Untick to hide online payment temporarily (Cash on Delivery still works).</p>
  </div>

  <button type="submit" class="btn-gold">Save Razorpay settings</button>
</form>
@endsection
