function bindStaticHtmlPage(productsJsonUrl){
  /*
   * Hydrate the legacy .html pages so they behave like the live Laravel shop.
   *
   * On the stale .html pages the JS still points at product.html / checkout.html
   * and the in-page links point at sarees.html etc. This module:
   *   1) hydrates window.PRODUCTS from /api/products (or legacy products.js)
   *   2) rewrites the in-page hard-coded .html links to live Laravel routes
   *   3) installs an onclick interceptor so any .html navigation is caught and
   *      redirected before it can 404.
   */
  var already = false;
  function once(){
    if(already) return;
    already = true;

    // 1) hydrate PRODUCTS
    if(typeof PRODUCTS === 'undefined'){
      var src = productsJsonUrl || '/api/products';
      if(navigator.onLine !== false){
        fetch(src).then(function(r){return r.ok ? r.json() : null;})
          .then(function(data){
            if(data && Array.isArray(data)) window.PRODUCTS = data;
          })
          .catch(function(){ /* leave PRODUCTS undefined; script.js degrades gracefully */ });
      }
    }

    // 2) rewrite in-page <a href="...html"> to live routes
    var LINK_MAP = {
      'sarees.html': '/sarees',
      'product.html': '/sarees',
      'checkout.html': '/checkout',
      'collections.html': '/collections',
      'about.html': '/about',
      'contact.html': '/contact',
      'index.html': '/'
    };
    Array.from(document.querySelectorAll('a[href]')).forEach(function(a){
      var h = a.getAttribute('href');
      if(h && h.indexOf('.html') !== -1){
        var base = h.split('?')[0];
        if(LINK_MAP[base]){
          a.setAttribute('href', LINK_MAP[base] + (h.indexOf('?') !== -1 ? h.slice(h.indexOf('?')) : ''));
        }
      }
    });

    // 3) catch any remaining .html navigation (e.g. window.location.href = 'product.html?id=...')
    var navGuard = function(){
      var done = false;
      var orig = window.location.href;
      Object.defineProperty(window.location, 'href', {
        get: function(){ return orig; },
        set: function(v){
          if(done) return;
          if(typeof v === 'string' && v.indexOf('.html') !== -1){
            var id = '';
            var m = v.match(/product\.html[?#]?(?:id=)?([^\s&]+)/i);
            if(m) id = m[1];
            if(/product\.html/i.test(v) && id){
              window.location.href = '/product/' + encodeURIComponent(id);
            } else if(/checkout\.html/i.test(v)){
              window.location.href = '/checkout';
            } else if(/sarees\.html/i.test(v)){
              window.location.href = '/sarees';
            } else if(/collections\.html/i.test(v)){
              window.location.href = '/collections';
            } else if(/about\.html/i.test(v)){
              window.location.href = '/about';
            } else if(/contact\.html/i.test(v)){
              window.location.href = '/contact';
            } else if(/index\.html/i.test(v) || /^\/?$/.test(v)){
              window.location.href = '/';
            } else {
              window.location.href = v;
            }
            done = true;
          } else {
            window.location.href = v;
          }
        }
      });
    };
    navGuard();
  }
  once();
}
