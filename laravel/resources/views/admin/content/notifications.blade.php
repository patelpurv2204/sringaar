@extends('admin.layout')

@section('title', 'Notifications & bills')

@section('content')
<h1>Notifications &amp; bills</h1>
<p>
  Choose where order alerts are sent, and the details printed at the top and bottom of
  every customer bill. Each new order emails the shopper their bill, emails you the order
  details, and both messages link to the printable invoice.
</p>

<div class="card {{ $mailState === 'configured' ? 'ok' : 'alert' }}" style="margin-bottom:22px">
  <b>
    @if($mailState === 'configured')
      SMTP credentials present for {{ $smtpUser }} — confirm delivery
    @elseif($mailState === 'log')
      Mail driver is “{{ $mailer }}” — nothing is delivered
    @else
      Email not configured
    @endif
  </b>
  <span>
    @if($mailState === 'configured')
      A username and password exist in <code>.env</code>, but that only proves they were entered —
      Gmail still rejects them if they are not a valid App Password.
      <b>Click “Send a test email”</b>: a success message means real mail is flowing, and a
      failure shows the exact reason here (Gmail reports “535 Username and Password not accepted”
      when the password is not an App Password).
    @elseif($mailState === 'log')
      Outgoing mail is being written to <code>storage/logs/laravel.log</code> instead of delivered,
      so the owner and shoppers receive no email.
    @else
      No SMTP username/password in <code>.env</code>. To send real mail without owning a domain,
      set these and run <code>php artisan config:clear</code>:
      <code>MAIL_MAILER=failover</code>, <code>MAIL_HOST=smtp.gmail.com</code>,
      <code>MAIL_PORT=587</code>, <code>MAIL_USERNAME</code> = a Gmail address, and
      <code>MAIL_PASSWORD</code> = a 16-character Google App Password
      (Google Account → Security → 2-Step Verification → App passwords).
    @endif
  </span>
</div>

<form method="POST" action="{{ route('admin.notifications.update') }}" novalidate>
  @csrf

  <div class="field">
    <label for="order_notify_email">Order notification email <span class="req">*</span></label>
    <input id="order_notify_email"
           name="order_notify_email"
           type="email"
           maxlength="190"
           value="{{ old('order_notify_email', $notifyEmail) }}"
           required>
    <div class="hint">Every new order is emailed here. Default comes from <code>ADMIN_EMAIL</code> in <code>.env</code>.</div>
    @error('order_notify_email')
    <p class="err">{{ $message }}</p>
    @enderror
  </div>

  <div class="field">
    <label for="invoice_legal_name">Shop / legal name on bills</label>
    <input id="invoice_legal_name" name="invoice_legal_name" type="text" maxlength="190"
           value="{{ old('invoice_legal_name', $legalName) }}">
  </div>

  <div class="field">
    <label for="invoice_gstin">GSTIN</label>
    <div class="field-row">
      <input id="invoice_gstin" name="invoice_gstin" type="text" maxlength="20"
             value="{{ old('invoice_gstin', $gstin) }}" placeholder="Optional">
      <span class="field-suffix">When filled, the bill is titled “Tax invoice”</span>
    </div>
  </div>

  <div class="field">
    <label for="invoice_note">Bill footer note</label>
    <textarea id="invoice_note" name="invoice_note" maxlength="500" rows="3">{{ old('invoice_note', $note) }}</textarea>
  </div>

  <button type="submit" class="btn-gold">Save notification &amp; bill settings</button>
</form>

<form method="POST" action="{{ route('admin.notifications.test') }}" style="margin-top:14px">
  @csrf
  <button type="submit" class="btn ghost">Send a test email to {{ $notifyEmail }}</button>
</form>
@endsection
