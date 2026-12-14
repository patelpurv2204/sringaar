/* ============ SRINGAAR CATALOG BRIDGE (Laravel) ============ */
/* Serves the same role as the old products.js: exposes a global PRODUCTS
   array in the exact same shape. Data comes from the Laravel database
   (rendered server-side into the page) or from the JSON API as fallback. */
(function () {
  var DATA_URL = '/api/products';

  function boot(products) {
    window.PRODUCTS = products;
    document.dispatchEvent(new CustomEvent('sr:catalog-ready'));
  }

  // 1) Server-rendered catalog (Blade injects SR_CATALOG_DATA on every page)
  if (window.SR_CATALOG_DATA && window.SR_CATALOG_DATA.length) {
    boot(window.SR_CATALOG_DATA);
    return;
  }

  // 2) Fallback: fetch from the JSON API
  fetch(DATA_URL)
    .then(function (r) { return r.json(); })
    .then(function (data) {
      boot(Array.isArray(data) ? data : data.products || []);
    })
    .catch(function (err) {
      console.error('Failed to load catalog from ' + DATA_URL, err);
      boot([]);
    });
})();
