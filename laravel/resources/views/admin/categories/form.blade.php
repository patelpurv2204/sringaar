@extends('admin.layout')

@section('title', $category ? 'Edit category' : 'New category')

@section('content')
<h1>{{ $category ? 'Edit category' : 'New category' }}</h1>
<p>Categories appear as filter chips on the shop page and as footer links.</p>

<form method="POST" enctype="multipart/form-data"
      action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
  @csrf
  @if($category) @method('PUT') @endif

  <div class="panel">
    <div class="row c2">
      <div class="field">
        <label for="f_name">Name *</label>
        <input id="f_name" type="text" name="name" value="{{ old('name', $category?->name) }}" required>
      </div>
      <div class="field">
        <label for="f_slug">Slug</label>
        <input id="f_slug" type="text" name="slug" value="{{ old('slug', $category?->slug) }}" placeholder="kanjivaram">
        <div class="hint">Used in URLs and the shop filter (?cat=…). Leave blank to auto-name.</div>
      </div>
    </div>

    <div class="row c3">
      <div class="field">
        <label for="f_parent">Parent category</label>
        <select id="f_parent" name="parent_id">
          <option value="">— none (top level) —</option>
          @foreach($parents as $p)
            <option value="{{ $p->id }}" @selected((string) old('parent_id', $category?->parent_id) === (string) $p->id)>
              {{ $p->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="f_itemno">Sort order</label>
        <input id="f_itemno" type="number" min="0" name="item_no" value="{{ old('item_no', $category?->item_no) }}">
      </div>
      <div class="field">
        <label for="f_heading">Section heading</label>
        <input id="f_heading" type="text" name="heading" value="{{ old('heading', $category?->heading) }}">
      </div>
    </div>

    <div class="field">
      <label for="f_desc">Short description</label>
      <textarea id="f_desc" name="description">{{ old('description', $category?->description) }}</textarea>
    </div>

    <div class="field">
      <label for="f_fulldesc">Full description</label>
      <textarea id="f_fulldesc" class="tall" name="full_description">{{ old('full_description', $category?->full_description) }}</textarea>
    </div>

    <div class="field">
      <label for="f_ptitle">Page title (SEO)</label>
      <input id="f_ptitle" type="text" name="page_title" value="{{ old('page_title', $category?->page_title) }}">
    </div>

    <label class="check">
      <input type="checkbox" name="status" value="1" @checked(old('status', $category ? (bool) $category->status : true))>
      <span><b>Live (visible in navigation & filters)</b>Hidden categories stay in the database but disappear from the storefront.</span>
    </label>
  </div>

  <h2>Image</h2>
  <div class="panel">
    <div class="field">
      <div class="imgfield">
        @if(old('image', $category?->image))
          <img src="{{ old('image', $category?->image) }}" alt="">
        @else
          <div class="none">∅</div>
        @endif
        <div class="meta">
          <input type="text" name="image" value="{{ old('image', $category?->image) }}"
                 placeholder="https://… or /uploads/…" style="margin-bottom:8px">
          <input type="file" name="image_file" accept="image/*">
          <div class="hint">Shown as the category tile on the home page.</div>
        </div>
      </div>
    </div>
    <div class="field">
      <label for="f_ititle">Image tooltip / alt text</label>
      <input id="f_ititle" type="text" name="image_title" value="{{ old('image_title', $category?->image_title) }}">
    </div>
  </div>

  <div class="form-actions">
    <button class="btn" type="submit">{{ $category ? 'Save changes' : 'Create category' }}</button>
    <a class="btn ghost" href="{{ route('admin.categories.index') }}">Cancel</a>
  </div>
</form>
@endsection
