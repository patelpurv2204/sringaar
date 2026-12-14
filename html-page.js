function bindStaticHtmlPage(productsJsonUrl){
  /* Hydrate the static build's PRODUCTS global from the public /api/products
     endpoint so links/buttons/articles on the stale .html pages behave like the
     live shop even though they predate the Laravel build pipeline. */
  if(typeof PRODUCTS !== 'undefined') return;
  var pre = document.createElement('pre'); pre.style.display='none'; document.body.appendChild(pre);
  fetch(productsJsonUrl||'/api/products').then(function(r){return r.ok?r.json():null;})
    .then(function(data){
      if(!data){ pre.remove(); return; }
      window.PRODUCTS = data;
      pre.remove();
    });
}
