/* ============================================================
   SRINGAAR CURRENCY / REGION SYSTEM
   ------------------------------------------------------------
   Country-wise pricing for international shoppers.

   HOW IT WORKS
   - PRODUCTS carry base prices in INR (products.js).
   - REGIONS below define each shipping zone: currency, symbol,
     a markup multiplier on the base INR price, and estimated
     delivery in days.
   - On first visit the shopper's country is guessed from their
     browser locale/timezone, stored in localStorage, and every
     price on the site renders in that region's currency.
   - The header selector (flag + currency code) lets shoppers
     switch regions manually at any time.

   TO ADJUST PRICING: edit the `markup` and `rate` values per
   region — nothing else needs to change.
   ============================================================ */
(function(){
  'use strict';

  /* ---------- region table ---------- */
  /* markup: multiplier applied to base INR price (covers duties,
     international shipping & payment fees). rate: INR per unit. */
  const REGIONS = [
    { code:'IN', flag:'🇮🇳', name:'India',            cur:'INR', sym:'₹',  rate:1,     markup:1,      delivery:'2–5 days', taxNote:'Inclusive of all taxes' },
    { code:'US', flag:'🇺🇸', name:'United States',    cur:'USD', sym:'$',  rate:1/83,  markup:1.18,   delivery:'5–8 days', taxNote:'Duties & taxes included' },
    { code:'CA', flag:'🇨🇦', name:'Canada',           cur:'CAD', sym:'C$', rate:1/61,  markup:1.18,   delivery:'6–9 days', taxNote:'Duties & taxes included' },
    { code:'GB', flag:'🇬🇧', name:'United Kingdom',   cur:'GBP', sym:'£',  rate:1/105, markup:1.18,   delivery:'4–7 days', taxNote:'VAT included' },
    { code:'AU', flag:'🇦🇺', name:'Australia',        cur:'AUD', sym:'A$', rate:1/55,  markup:1.18,   delivery:'6–9 days', taxNote:'GST included' },
    { code:'AE', flag:'🇦🇪', name:'UAE & Gulf',       cur:'AED', sym:'AED ',rate:1/23, markup:1.15,   delivery:'3–5 days', taxNote:'Duties & taxes included' },
    { code:'SG', flag:'🇸🇬', name:'Singapore',        cur:'SGD', sym:'S$', rate:1/62,  markup:1.18,   delivery:'4–7 days', taxNote:'GST included' },
    { code:'DE', flag:'🇩🇪', name:'Europe (EU)',      cur:'EUR', sym:'€',  rate:1/90,  markup:1.2,    delivery:'4–7 days', taxNote:'VAT included' }
  ];

  const LS_KEY = 'sringaarRegion';

  let region = null;
  const listeners = [];

  /* ---------- detection ---------- */
  function detect(){
    const saved = localStorage.getItem(LS_KEY);
    if(saved){
      const r = REGIONS.find(function(x){ return x.code === saved; });
      if(r) return r;
    }
    // guess from browser locale, e.g. "en-US", "hi-IN"
    const loc = (navigator.language || 'en-IN').split('-')[1] || '';
    const guess = REGIONS.find(function(x){ return x.code === loc.toUpperCase(); });
    return guess || REGIONS[0];
  }

  /* ---------- public API ---------- */
  function convert(baseInr){
    return baseInr * region.markup * region.rate;
  }
  function format(baseInr){
    const v = convert(baseInr);
    // INR uses Indian grouping (1,23,456); others use standard grouping
    const num = region.code === 'IN'
      ? Math.round(v).toLocaleString('en-IN')
      : Math.round(v).toLocaleString('en-US');
    return region.sym + ' ' + num;
  }
  function setRegion(code){
    const r = REGIONS.find(function(x){ return x.code === code; });
    if(!r) return;
    region = r;
    try{ localStorage.setItem(LS_KEY, code); }catch(e){}
    renderSelector();
    listeners.forEach(function(fn){ fn(r); });
  }
  function onChange(fn){ listeners.push(fn); }
  function get(){ return region; }

  /* ---------- header selector ---------- */
  function renderSelector(){
    // The header uses the custom button/menu built by buildSelector(); an older
    // build also had a native <select id="regionSelect">. Update whichever exists
    // instead of returning early when the select is absent (which left the
    // header's currency label blank).
    const sel = document.getElementById('regionSelect');
    if(sel) sel.value = region.code;
    const lbl = document.getElementById('regionLabel');
    if(lbl) lbl.textContent = region.flag + ' ' + region.cur;
  }

  function buildSelector(){
    const holder = document.getElementById('regionSwitcher');
    if(!holder) return;
    holder.innerHTML =
      '<button class="region-btn" id="regionBtn" type="button" aria-haspopup="listbox" aria-expanded="false">' +
        '<span id="regionLabel"></span>' +
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>' +
      '</button>' +
      '<ul class="region-menu" id="regionMenu" role="listbox"></ul>';
    const menu = holder.querySelector('#regionMenu');
    menu.innerHTML = REGIONS.map(function(r){
      return '<li role="option" data-code="' + r.code + '">' +
        '<span class="rg-flag">' + r.flag + '</span>' +
        '<span class="rg-name">' + r.name + '</span>' +
        '<span class="rg-cur">' + r.cur + r.code + '</span>' +
      '</li>';
    }).join('');
    const btn = holder.querySelector('#regionBtn');
    btn.addEventListener('click', function(e){
      e.stopPropagation();
      const open = holder.classList.toggle('open');
      btn.setAttribute('aria-expanded', open);
    });
    menu.addEventListener('click', function(e){
      const li = e.target.closest('li[data-code]');
      if(!li) return;
      setRegion(li.dataset.code);
      holder.classList.remove('open');
    });
    document.addEventListener('click', function(e){
      if(!e.target.closest('#regionSwitcher')) holder.classList.remove('open');
    });
    renderSelector();
  }

  /* ---------- boot ---------- */
  region = detect();
  buildSelector();

  /* re-render any element carrying data-price when region changes */
  onChange(function(){
    document.querySelectorAll('[data-price]').forEach(function(el){
      const base = parseFloat(el.dataset.price);
      if(!isNaN(base)) el.textContent = format(base);
    });
  });

  /* ---------- expose ---------- */
  window.SRPrice = {
    format: format,
    convert: convert,
    get: get,
    setRegion: setRegion,
    onChange: onChange,
    regions: REGIONS,
    delivery: function(){ return region.delivery; },
    taxNote: function(){ return region.taxNote; }
  };
})();
