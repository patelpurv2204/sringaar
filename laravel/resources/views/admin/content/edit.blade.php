@extends('admin.layout')

@section('title', $section['label'])

@section('content')
<h1>{{ $section['label'] }}</h1>
<p>Edit the copy and images used on this part of the storefront. Leave an image link empty to keep it unchanged.</p>

<div class="sectiontabs">
  @foreach($all as $slug => $s)
    <a href="{{ route('admin.content.edit', $slug) }}" class="{{ $slug === $section['slug'] ? 'on' : '' }}">
      {{ $s['label'] }}
    </a>
  @endforeach
</div>

<form method="POST" enctype="multipart/form-data" action="{{ route('admin.content.update', $section['slug']) }}">
  @csrf

  <div class="panel">
    @foreach($section['fields'] as $field)
      @php($id = 'cf_' . $field['key'])

      @if($field['type'] === 'image')
        <div class="field">
          <label for="{{ $id }}_file">{{ $field['label'] }}@if($field['dirty'])<span class="dirty">● edited</span>@endif</label>
          <div class="imgfield">
            @if($field['value'])
              <img src="{{ $field['value'] }}" alt="">
            @else
              <div class="none">∅</div>
            @endif
            <div class="meta">
              <input type="text" name="{{ $field['key'] }}" value="{{ old($field['key'], $field['value']) }}"
                     placeholder="https://… or /uploads/…" style="margin-bottom:8px">
              <input type="file" id="{{ $id }}_file" name="{{ $field['key'] }}_file" accept="image/*">
              <div class="hint">Upload a file to replace the image, or paste a URL above.</div>
            </div>
          </div>
        </div>

      @elseif($field['type'] === 'html')
        <div class="field">
          <label for="{{ $id }}">{{ $field['label'] }}@if($field['dirty'])<span class="dirty">● edited</span>@endif</label>
          <textarea id="{{ $id }}" name="{{ $field['key'] }}" class="tall">{{ old($field['key'], $field['value']) }}</textarea>
          <div class="hint">HTML allowed — use &lt;br&gt; for line breaks and &lt;em&gt; for italics.</div>
        </div>

      @elseif($field['type'] === 'textarea' || $field['type'] === 'lines')
        <div class="field">
          <label for="{{ $id }}">{{ $field['label'] }}@if($field['dirty'])<span class="dirty">● edited</span>@endif</label>
          <textarea id="{{ $id }}" name="{{ $field['key'] }}" class="{{ $field['type'] === 'lines' ? 'tall' : '' }}">{{ old($field['key'], $field['value']) }}</textarea>
          @if($field['type'] === 'lines')
            <div class="hint">One item per line, separated by <b>|</b> (left part = title, right part = text).</div>
          @endif
        </div>

      @else
        <div class="field">
          <label for="{{ $id }}">{{ $field['label'] }}@if($field['dirty'])<span class="dirty">● edited</span>@endif</label>
          <input id="{{ $id }}" type="text" name="{{ $field['key'] }}" value="{{ old($field['key'], $field['value']) }}">
        </div>
      @endif
    @endforeach
  </div>

  <div class="form-actions">
    <button class="btn" type="submit">Save {{ $section['label'] }}</button>
    <a class="btn ghost" href="{{ route('admin.content.index') }}">Back to all sections</a>
  </div>
</form>
@endsection
