@extends('admin.layout')

@section('title', 'Site Content')

@section('content')
<h1>Site content</h1>
<p>Every piece of text and imagery on the storefront, grouped by page. Sections with a gold dot contain values that differ from the defaults.</p>
<p style="margin-top:16px"><a class="btn-line" href="{{ route('admin.uplift') }}" style="padding:10px 16px">International delivery pricing <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><polyline points="9 18 15 12 9 6"/></svg></a> <a class="btn-line" href="{{ route('admin.razorpay') }}" style="padding:10px 16px">Razorpay payment settings <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><polyline points="9 18 15 12 9 6"/></svg></a></p>

<div class="sectiontabs">
  @foreach($sections as $slug => $section)
    <a href="{{ route('admin.content.edit', $slug) }}">
      {{ $section['label'] }}
      @if(collect($section['fields'])->contains('dirty', true))<span class="dirty">●</span>@endif
    </a>
  @endforeach
</div>

<div class="quick">
  @foreach($sections as $slug => $section)
    <a href="{{ route('admin.content.edit', $slug) }}">
      {{ $section['label'] }}
      <em>{{ count($section['fields']) }} fields →</em>
    </a>
  @endforeach
  <a href="{{ route('admin.uplift') }}">
    International delivery
    <em>pricing →</em>
  </a>
  <a href="{{ route('admin.razorpay') }}">
    Razorpay payment
    <em>settings →</em>
  </a>
</div>
@endsection
