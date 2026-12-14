@extends('admin.layout')

@section('title', $band ? 'Edit band' : 'New band')

@section('content')
<h1>{{ $band ? 'Edit collection band' : 'New collection band' }}</h1>
<p>One full-width promo section on the collections page: image on one side, copy on the other.</p>

<form method="POST" enctype="multipart/form-data"
      action="{{ $band ? route('admin.collection-bands.update', $band) : route('admin.collection-bands.store') }}">
  @csrf
  @if($band) @method('PUT') @endif

  <div class="panel">
    <div class="row c2">
      <div class="field">
        <label for="f_eyebrow">Eyebrow *</label>
        <input id="f_eyebrow" type="text" name="eyebrow" value="{{ old('eyebrow', $band?->eyebrow) }}"
               placeholder="FESTIVE 2026" required>
      </div>
      <div class="field">
        <label for="f_title">Title *</label>
        <input id="f_title" type="text" name="title" value="{{ old('title', $band?->title) }}" required>
      </div>
    </div>

    <div class="field">
      <label for="f_desc">Description *</label>
      <textarea id="f_desc" name="description" required>{{ old('description', $band?->description) }}</textarea>
    </div>

    <div class="field">
      <label>Image *</label>
      <div class="imgfield">
        @if(old('image', $band?->image))
          <img src="{{ old('image', $band?->image) }}" alt="">
        @else
          <div class="none">∅</div>
        @endif
        <div class="meta">
          <input type="text" name="image" value="{{ old('image', $band?->image) }}"
                 placeholder="https://… or /uploads/…" style="margin-bottom:8px">
          <input type="file" name="image_file" accept="image/*">
          <div class="hint">Upload overrides the link.</div>
        </div>
      </div>
    </div>

    <div class="row c3">
      <div class="field">
        <label for="f_url">Button link</label>
        <input id="f_url" type="text" name="link_url" value="{{ old('link_url', $band?->link_url) }}" placeholder="/sarees">
      </div>
      <div class="field">
        <label for="f_text">Button label</label>
        <input id="f_text" type="text" name="link_text" value="{{ old('link_text', $band?->link_text ?? 'SHOP THE EDIT') }}">
      </div>
      <div class="field">
        <label for="f_order">Sort order</label>
        <input id="f_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $band?->sort_order ?? 0) }}">
      </div>
    </div>

    <label class="check">
      <input type="checkbox" name="flip" value="1" @checked(old('flip', $band?->flip))>
      <span><b>Flip layout</b>Image on the right instead of the left (alternates the row).</span>
    </label>
    <label class="check">
      <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $band ? $band->is_active : true))>
      <span><b>Active</b>Hidden bands stay saved but never show on the site.</span>
    </label>
  </div>

  <div class="form-actions">
    <button class="btn" type="submit">{{ $band ? 'Save changes' : 'Create band' }}</button>
    <a class="btn ghost" href="{{ route('admin.collection-bands.index') }}">Cancel</a>
  </div>
</form>
@endsection
