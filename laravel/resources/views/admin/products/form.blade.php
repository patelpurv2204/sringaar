@extends('admin.layout')

@section('title', $product ? 'Edit product' : 'New product')

@section('content')
<h1>{{ $product ? 'Edit product' : 'New product' }}</h1>
<p>{{ $product ? 'Update the details, images and visibility of “'.$product->name.'”.' : 'Add a new saree to the shop.' }}</p>

<form method="POST" enctype="multipart/form-data"
      action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}">
  @csrf
  @if($product) @method('PUT') @endif

  <div class="panel">
    <div class="row c2">
      <div class="field">
        <label for="f_name">Name *</label>
        <input id="f_name" type="text" name="name" value="{{ old('name', $product?->name) }}" required>
      </div>
      <div class="field">
        <label for="f_sku">SKU *</label>
        <input id="f_sku" type="text" name="sku" value="{{ old('sku', $product?->sku) }}" required>
        <div class="hint">Unique ID used in the URL and catalog (e.g. p13).</div>
      </div>
    </div>

    <div class="row c3">
      <div class="field">
        <label for="f_cat">Category</label>
        <select id="f_cat" name="category_id">
          <option value="">— none —</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected((string) old('category_id', $product?->category_id) === (string) $c->id)>
              {{ $c->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="f_price">Price (₹) *</label>
        <input id="f_price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product?->price) }}" required>
      </div>
      <div class="field">
        <label for="f_disc">Discounted price (₹)</label>
        <input id="f_disc" type="number" step="0.01" min="0" name="discounted_price" value="{{ old('discounted_price', $product?->discounted_price) }}">
      </div>
    </div>

    <div class="row c3">
      <div class="field">
        <label for="f_qty">Stock quantity</label>
        <input id="f_qty" type="number" min="0" name="quantity" value="{{ old('quantity', $product?->quantity ?? 0) }}">
      </div>
      <div class="field">
        <label for="f_itemno">Sort order</label>
        <input id="f_itemno" type="number" min="0" name="item_no" value="{{ old('item_no', $product?->item_no) }}">
        <div class="hint">Lower numbers appear first.</div>
      </div>
      <div class="field">
        <label for="f_badge">Badge</label>
        <input id="f_badge" type="text" name="badge" value="{{ old('badge', $product?->badge) }}" placeholder="Bestseller / New / Heirloom">
      </div>
    </div>

    <div class="row c3">
      <div class="field">
        <label for="f_rating">Rating (0–5)</label>
        <input id="f_rating" type="number" min="0" max="5" name="rating" value="{{ old('rating', $product?->rating ?? 5) }}">
      </div>
      <div class="field">
        <label for="f_reviews">Reviews count</label>
        <input id="f_reviews" type="number" min="0" name="reviews" value="{{ old('reviews', $product?->reviews ?? 0) }}">
      </div>
      <div class="field">
        <label for="f_slug">URL slug</label>
        <input id="f_slug" type="text" name="slug" value="{{ old('slug', $product?->slug) }}" placeholder="royal-purple-kanjivaram">
      </div>
    </div>

    <div class="field">
      <label for="f_blurb">Short blurb</label>
      <input id="f_blurb" type="text" name="blurb" value="{{ old('blurb', $product?->blurb) }}" maxlength="255">
      <div class="hint">One-line marketing sentence used in meta tags.</div>
    </div>

    <div class="field">
      <label for="f_desc">Description</label>
      <textarea id="f_desc" class="tall" name="description">{{ old('description', $product?->description) }}</textarea>
    </div>

    <div class="row c2">
      <div class="field"><label for="f_fabric">Fabric</label>
        <input id="f_fabric" type="text" name="fabric" value="{{ old('fabric', $product?->fabric) }}"></div>
      <div class="field"><label for="f_length">Length</label>
        <input id="f_length" type="text" name="length" value="{{ old('length', $product?->length) }}"></div>
      <div class="field"><label for="f_weave">Weave</label>
        <input id="f_weave" type="text" name="weave" value="{{ old('weave', $product?->weave) }}"></div>
      <div class="field"><label for="f_care">Care</label>
        <input id="f_care" type="text" name="care" value="{{ old('care', $product?->care) }}"></div>
    </div>
  </div>

  <h2>Visibility</h2>
  <div class="panel">
    <label class="check">
      <input type="checkbox" name="status" value="1" @checked(old('status', $product ? (bool) $product->status : true))>
      <span><b>Live (visible on the shop)</b>Uncheck to keep it as a draft — hidden from every page.</span>
    </label>
    <label class="check">
      <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product?->is_featured))>
      <span><b>Featured</b>Show in the home page “Royal Picks” grid.</span>
    </label>
    <label class="check">
      <input type="checkbox" name="is_new" value="1" @checked(old('is_new', $product?->is_new))>
      <span><b>New arrival</b>Show in the collections “Fresh Off the Loom” grid.</span>
    </label>
  </div>

  <h2>Images</h2>
  <div class="panel">
    <div class="row c3">
      @foreach(['image' => 'Main image (card)', 'img2' => 'Hover image (alt)', 'large' => 'Large image (product page)'] as $field => $label)
      <div class="field">
        <label>{{ $label }}</label>
        <div class="imgfield">
          @if(old($field, $product?->{$field}))
            <img src="{{ old($field, $product?->{$field}) }}" alt="">
          @else
            <div class="none">∅</div>
          @endif
          <div class="meta">
            <input type="text" name="{{ $field }}" value="{{ old($field, $product?->{$field}) }}"
                   placeholder="https://… or /uploads/…" style="margin-bottom:8px">
            <input type="file" name="{{ $field }}_file" accept="image/*">
            <div class="hint">Upload overrides the link above.</div>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    @if($product)
      <div class="field" style="margin-top:6px">
        <label>Gallery (extra photos)</label>
        <div class="imgfield">
          <div class="none">＋</div>
          <div class="meta">
            <input type="file" name="gallery_files[]" accept="image/*" multiple>
            <div class="hint">Pick several at once — they're appended to the gallery.</div>
          </div>
        </div>
        <div class="gallery-picks" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px"></div>
        @if($product->images->isNotEmpty())
          <div class="gallery">
            @foreach($product->images as $img)
              <figure>
                <img src="{{ $img->image }}" alt="">
                <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $img]) }}"
                      onsubmit="return confirm('Remove this image?')">
                  @csrf @method('DELETE')
                  <button class="btn danger" type="submit">✕</button>
                </form>
              </figure>
            @endforeach
          </div>
        @endif
      </div>
    @endif
  </div>

  <div class="form-actions">
    <button class="btn" type="submit">{{ $product ? 'Save changes' : 'Create product' }}</button>
    <button class="btn ghost" type="submit" formnovalidate formtarget="_blank"
            formaction="{{ $product ? route('admin.products.preview.for', $product) : route('admin.products.preview') }}"
            title="Open the storefront page for your current changes in a new tab — nothing is saved">Preview</button>
    <a class="btn ghost" href="{{ route('admin.products.index') }}">Cancel</a>
  </div>
</form>

<script>
/* Quick image preview: show the picked file (or typed URL) instantly. */
(function () {
  function parts(field) {
    var img = field.querySelector('img');
    var none = field.querySelector('.none');
    if (!img) {
      img = document.createElement('img');
      img.alt = '';
      img.style.display = 'none';
      if (none) field.insertBefore(img, none); else field.insertBefore(img, field.firstChild);
    }
    return { img: img, none: none };
  }

  function render(p, src) {
    if (src) {
      p.img.src = src;
      p.img.style.display = '';
      if (p.none) p.none.style.display = 'none';
    } else {
      p.img.style.display = 'none';
      p.img.removeAttribute('src');
      if (p.none) p.none.style.display = '';
    }
  }

  document.querySelectorAll('.imgfield').forEach(function (field) {
    var text = field.querySelector('input[type="text"]');
    var file = field.querySelector('input[type="file"]:not([multiple])');
    if (!text && !file) return; // gallery field is handled separately below

    var p = parts(field);
    var objectUrl = null;
    var current = function () { return objectUrl || (text ? text.value.trim() : ''); };

    if (text) {
      text.addEventListener('input', function () { render(p, current()); });
    }
    if (file) {
      file.addEventListener('change', function () {
        if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
        if (file.files && file.files[0]) objectUrl = URL.createObjectURL(file.files[0]);
        render(p, current());
      });
    }
  });

  /* Gallery: thumbnails for the freshly picked files (nothing uploaded yet). */
  var picks = document.querySelector('.gallery-picks');
  var input = document.querySelector('input[name="gallery_files[]"]');
  if (picks && input) {
    var urls = [];
    input.addEventListener('change', function () {
      urls.forEach(URL.revokeObjectURL);
      urls = [];
      picks.innerHTML = '';
      Array.prototype.forEach.call(input.files || [], function (f) {
        var u = URL.createObjectURL(f);
        urls.push(u);
        var im = document.createElement('img');
        im.src = u;
        im.alt = '';
        im.style.cssText = 'width:70px;height:70px;object-fit:cover;border-radius:8px;border:1px solid var(--line)';
        picks.appendChild(im);
      });
    });
  }
})();
</script>
@endsection
