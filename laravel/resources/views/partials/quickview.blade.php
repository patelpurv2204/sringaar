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
      <div class="qv-sizes">
        <span class="qv-size on">With blouse piece</span>
        <span class="qv-size">Unstitched blouse</span>
      </div>
      <div class="qv-actions">
        <button class="btn-gold" id="qvBuy">BUY NOW</button>
        <button class="btn-line" id="qvAdd">ADD TO CART</button>
      </div>
      <a class="qv-full" id="qvFull" href="#">View full details &rarr;</a>
    </div>
  </div>
</div>
