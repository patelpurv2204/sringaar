@extends('admin.layout')

@section('title', $slide ? 'Edit slide' : 'New slide')

@section('content')
<h1>{{ $slide ? 'Edit slide' : 'New slide' }}</h1>
<p>Each slide is a full-bleed background image with a label in the bottom-left corner.</p>

<form method="POST" enctype="multipart/form-data"
      action="{{ $slide ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store') }}">
  @csrf
  @if($slide) @method('PUT') @endif

  <div class="panel">
    <div class="field">
      <label for="f_label">Label *</label>
      <textarea id="f_label" name="label" required placeholder="Pure Silk&#10;Kanjivaram">{{ old('label', $slide?->label) }}</textarea>
      <div class="hint">Press Enter for a line break — each line becomes a row in the hero label.</div>
    </div>

    <div class="field">
      <label>Background image *</label>
      <div class="imgfield">
        @if(old('image', $slide?->image))
          <img src="{{ old('image', $slide?->image) }}" alt="">
        @else
          <div class="none">∅</div>
        @endif
        <div class="meta">
          <input type="text" name="image" value="{{ old('image', $slide?->image) }}"
                 placeholder="https://… or /uploads/…" style="margin-bottom:8px">
          <input type="file" name="image_file" accept="image/*">
          <div class="hint">A wide image (1600px+) works best. Upload overrides the link.</div>
        </div>
      </div>
    </div>

    <div class="row c2">
      <div class="field">
        <label for="f_order">Sort order</label>
        <input id="f_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $slide?->sort_order ?? 0) }}">
      </div>
      <div class="field" style="padding-top:24px">
        <label class="check">
          <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slide ? $slide->is_active : true))>
          <span><b>Active</b>Inactive slides stay saved but never show on the site.</span>
        </label>
      </div>
    </div>
  </div>

  <div class="form-actions">
    <button class="btn" type="submit">{{ $slide ? 'Save changes' : 'Create slide' }}</button>
    <a class="btn ghost" href="{{ route('admin.hero-slides.index') }}">Cancel</a>
  </div>
</form>
@endsection
