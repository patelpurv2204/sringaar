{{-- Reusable product card. Expects $p (Product model) and optional $d (animation delay seconds). --}}
@php($d = $d ?? 0)
<article class="prod-card reveal" data-id="{{ $p->sku }}" data-cat="{{ $p->category?->slug ?? '' }}" style="--d:{{ $d }}s">
  <div class="prod-photo">
    <img src="{{ $p->image }}" alt="{{ $p->name }}" width="600" height="800" loading="lazy" decoding="async">
    @if($p->img2)
    <img class="img-alt" src="{{ $p->img2 }}" alt="" aria-hidden="true" width="600" height="800" loading="lazy" decoding="async">
    @endif
    <button class="qv-btn" aria-label="{{ App\Models\Setting::text('card_quick_view') }}"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.6" y2="16.6"/></svg><span>{{ App\Models\Setting::text('card_quick_view') }}</span></button>
    <button class="fav" aria-label="{{ App\Models\Setting::text('card_wishlist_aria') }}"><svg viewBox="0 0 24 24"><path d="M20.8 8.6c0 5-8.8 10-8.8 10s-8.8-5-8.8-10a4.6 4.6 0 0 1 8.8-2 4.6 4.6 0 0 1 8.8 2Z"/></svg></button>
    <button class="add">{{ App\Models\Setting::text('card_add_to_cart') }}</button>
  </div>
  <div class="prod-info">
    <h4>{{ $p->name }}</h4>
    <div class="price" data-price="{{ $p->price }}">&#8377; {{ number_format($p->price) }}</div>
    <div class="rating"><span class="stars">{{ str_repeat('★', (int) $p->rating) }}{{ str_repeat('☆', 5 - (int) $p->rating) }} ({{ $p->reviews }})</span></div>
  </div>
</article>
