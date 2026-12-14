{{-- ============ QUICK VIEW MODAL ============ --}}
<div class="qv-overlay" id="qvOverlay" aria-hidden="true">
  <div class="qv-modal" role="dialog" aria-modal="true" aria-label="Quick view">
    <button class="qv-x" id="qvClose" aria-label="Close quick view">&times;</button>
    <div class="qv-media"><img id="qvImg" src="" alt=""></div>
    <div class="qv-info">
      <div class="eyebrow" id="qvCat"></div>
      <h3 id="qvName"></h3>
      <div class="rating"><span class="stars" id="qvStars"></span> <span id="qvReviews"></span></div>
      <div class="qv-price" id="qvPrice"></div>
      <p class="qv-desc" id="qvDesc"></p>
      @php($qvVariants = collect(preg_split('/\r?\n/', App\Models\Setting::text('qv_variants')))->filter(fn ($l) => trim($l) !== ''))
      <div class="qv-sizes">
        @foreach($qvVariants as $i => $variant)
        <span class="qv-size {{ $i === 0 ? 'on' : '' }}">{{ trim($variant) }}</span>
        @endforeach
      </div>
      <div class="qv-actions">
        <button class="btn-gold" id="qvBuy">{{ App\Models\Setting::text('qv_buy') }}</button>
        <button class="btn-line" id="qvAdd">{{ App\Models\Setting::text('qv_add') }}</button>
      </div>
      <a class="qv-full" id="qvFull" href="#">{{ App\Models\Setting::text('qv_full') }}</a>
    </div>
  </div>
</div>
