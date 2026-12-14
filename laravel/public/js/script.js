(function(){
  'use strict';
  const RM = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const FINE = window.matchMedia('(hover:hover) and (pointer:fine)').matches;

  /* ---------- editable storefront copy ----------
     Populated by layouts/app.blade.php from config/site_content.php through
     Setting::text(), so everything below is editable in Admin > Site Content.
     T() falls back to the built-in default when a key is missing or blank. */
  const COPY = window.SR_CONTENT || {};
  function T(key, fallback){
    const v = COPY[key];
    return (v === undefined || v === null || v === '') ? (fallback || '') : v;
  }
  function Tlines(key, fallback){
    return String(T(key, fallback || '')).split(/\r?\n/).map(function(s){ return s.trim(); }).filter(Boolean);
  }

  /* ---------- preloader ---------- */
  const t0 = performance.now();
  const loader = document.getElementById('loader');
  let done = false;
  function finishLoad(){
    if(done) return; done = true;
    const wait = Math.max(0, 1300 - (performance.now() - t0));
    setTimeout(function(){
      if(loader) loader.classList.add('done');
      document.body.classList.remove('is-loading');
      document.body.classList.add('loaded');
    }, RM ? 0 : wait);
  }
  // safety first, in case anything below throws
  setTimeout(finishLoad, 4000);
  window.addEventListener('load', finishLoad);
  if(document.readyState === 'complete') finishLoad();

  /* ---------- hero headline word split (home only) ---------- */
  if(!RM && document.getElementById('heroTitle')){
    try{
      const title = document.getElementById('heroTitle');
      let wi = 0;
      (function walk(node){
        Array.from(node.childNodes).forEach(function(child){
          if(child.nodeType === 3){
            const frag = document.createDocumentFragment();
            child.textContent.split(/(\s+)/).forEach(function(part){
              if(!part) return;
              if(/^\s+$/.test(part)){ frag.appendChild(document.createTextNode(part)); return; }
              const outer = document.createElement('span'); outer.className = 'w';
              const inner = document.createElement('span'); inner.className = 'wi';
              inner.textContent = part;
              inner.style.transitionDelay = (0.35 + wi * 0.075) + 's';
              wi++;
              outer.appendChild(inner); frag.appendChild(outer);
            });
            node.replaceChild(frag, child);
          } else if(child.nodeType === 1 && child.tagName !== 'BR'){
            walk(child);
          }
        });
      })(title);
    }catch(e){ /* graceful: plain headline stays */ }
  }

  /* ---------- scroll reveals ---------- */
  const revealEls = Array.from(document.querySelectorAll('.reveal'));
  const drawIcons = function(root){
    root.querySelectorAll('.benefit svg *').forEach(function(shape){
      try{
        const L = shape.getTotalLength ? shape.getTotalLength() : 0;
        if(L){ shape.style.strokeDasharray = L; shape.style.strokeDashoffset = 0; }
      }catch(e){}
    });
  };
  if('IntersectionObserver' in window){
    // prime benefit icons for the draw-in
    if(!RM){
      document.querySelectorAll('.benefit svg *').forEach(function(shape){
        try{
          const L = shape.getTotalLength ? shape.getTotalLength() : 0;
          if(L){ shape.style.strokeDasharray = L; shape.style.strokeDashoffset = L; }
        }catch(e){}
      });
    }
    const io = new IntersectionObserver(function(entries){
      entries.forEach(function(en){
        if(en.isIntersecting){
          en.target.classList.add('in');
          if(en.target.classList.contains('benefit')) drawIcons(en.target);
          io.unobserve(en.target);
        }
      });
    }, {threshold:.18, rootMargin:'0px 0px -40px 0px'});
    revealEls.forEach(function(el){ io.observe(el); });

    // section-level triggers for decos
    const sio = new IntersectionObserver(function(entries){
      entries.forEach(function(en){
        if(en.isIntersecting){ en.target.classList.add('in-view'); sio.unobserve(en.target); }
      });
    }, {threshold:.12});
    document.querySelectorAll('.categories, .story').forEach(function(el){ sio.observe(el); });
  } else {
    revealEls.forEach(function(el){ el.classList.add('in'); });
    document.querySelectorAll('.benefit').forEach(drawIcons);
  }

  /* ---------- shared price formatting (country-wise, via currency.js) ---------- */
  function fmtPrice(baseInr){
    if(window.SRPrice) return window.SRPrice.format(baseInr);
    return '\u20B9 ' + Math.round(baseInr).toLocaleString('en-IN');
  }

  /* ---------- toast (with optional action button) ---------- */
  const toast = document.getElementById('toast');
  let toastTimer;
  function showToast(msg, action){
    if(!toast) return;
    toast.innerHTML = '';
    const span = document.createElement('span');
    span.textContent = msg;
    toast.appendChild(span);
    if(action && action.label){
      const b = document.createElement('button');
      b.className = 'toast-act';
      b.type = 'button';
      b.textContent = action.label;
      b.addEventListener('click', function(){
        toast.classList.remove('show');
        if(typeof action.onClick === 'function') action.onClick();
      });
      toast.appendChild(b);
    }
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function(){ toast.classList.remove('show'); }, 2600);
  }

  /* ---------- hero slider (home only) ---------- */
  const slides = Array.from(document.querySelectorAll('.slide'));
  const labels = ['Pure Silk<br>Kanjivaram', 'Handwoven<br>Banarasi', 'Festive<br>Party Wear'];
  const heroLabel = document.getElementById('heroLabel');
  if(slides.length && heroLabel){
  let idx = 0, sliderTimer;
  function go(n){
    slides[idx].classList.remove('is-active');
    idx = (n + slides.length) % slides.length;
    slides[idx].classList.add('is-active');
    heroLabel.innerHTML = labels[idx];
    heroLabel.classList.remove('swap');
    void heroLabel.offsetWidth;
    heroLabel.classList.add('swap');
  }
  function auto(){ clearInterval(sliderTimer); sliderTimer = setInterval(function(){ go(idx + 1); }, 6500); }
  document.getElementById('nextSlide').addEventListener('click', function(){ go(idx + 1); auto(); });
  document.getElementById('prevSlide').addEventListener('click', function(){ go(idx - 1); auto(); });
  auto();
  }

  /* ---------- checkout page (real cart lines) ---------- */
  const orderItems = document.getElementById('orderItems');
  if(orderItems && typeof PRODUCTS !== 'undefined'){
    let lines = [];
    const buyNowRaw = sessionStorage.getItem('sringaarBuyNow');
    if(buyNowRaw){
      try{
        const bn = JSON.parse(buyNowRaw);
        const p = PRODUCTS.find(function(x){ return x.id === bn.id; });
        if(p) lines.push({ p: p, qty: bn.qty || 1, label: 'Buy now' });
      }catch(e){}
    }
    if(!lines.length){
      /* read persisted cart directly (cart array is declared later in this IIFE) */
      let saved = [];
      try{ saved = JSON.parse(localStorage.getItem('sringaarCartItems') || '[]'); }catch(e){}
      (Array.isArray(saved) ? saved : []).forEach(function(l){
        const p = PRODUCTS.find(function(x){ return x.id === l.id; });
        if(p) lines.push({ p: p, qty: l.qty || 1, label: (l.qty || 1) + ((l.qty || 1) > 1 ? ' \u00D7' : '') });
      });
    }
    if(lines.length){
      let total = 0;
      orderItems.innerHTML = lines.map(function(l){
        total += l.p.price * l.qty;
        return '<div class="order-item">' +
          '<img src="' + l.p.img + '" alt="' + esc(l.p.name) + '">' +
          '<div><div class="oi-name">' + esc(l.p.name) + '</div>' +
          '<div class="oi-meta">' + l.label + ' \u00B7 ' + l.p.fabric + '</div></div>' +
          '<div class="oi-price">' + fmtPrice(l.p.price * l.qty) + '</div>' +
        '</div>';
      }).join('');
      document.getElementById('orderTotal').textContent = fmtPrice(total);
    } else {
      orderItems.innerHTML = '<p class="sum-note" style="margin-top:16px">' + esc(T('checkout_empty_cart', 'Your order is empty.')) + ' <a href="/sarees" style="color:var(--gold-2)">' + esc(T('pdp_not_found_cta', 'Browse all sarees \u2192')) + '</a></p>';
      document.getElementById('orderTotal').textContent = fmtPrice(0);
      const po = document.getElementById('placeOrder');
      if(po) po.disabled = true;
    }

    /* Lazily pull in the Razorpay Checkout SDK only when it is actually needed. */
    function loadRazorpay(){
      return new Promise(function(resolve, reject){
        if(window.Razorpay) return resolve();
        const s = document.createElement('script');
        s.src = 'https://checkout.razorpay.com/v1/checkout.js';
        s.async = true;
        s.onload = function(){ resolve(); };
        s.onerror = function(){ reject(new Error('razorpay-sdk')); };
        document.head.appendChild(s);
      });
    }

    /* Laravel validation errors arrive as { message, errors: { field: [..] } }. */
    function orderError(data){
      if(data && data.errors){
        const key = Object.keys(data.errors)[0];
        if(key && data.errors[key] && data.errors[key][0]) return data.errors[key][0];
      }
      return (data && (data.error || data.message)) || T('toast_order_failed', 'Could not place the order. Please try again.');
    }

    const checkoutForm = document.getElementById('checkoutForm');
    const csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

    function postJson(url, body){
      return fetch(url, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(body)
      }).then(function(res){
        return res.json().catch(function(){ return {}; }).then(function(data){
          return { ok: res.ok, status: res.status, data: data };
        });
      });
    }

    checkoutForm.addEventListener('submit', function(e){
      e.preventDefault();
      if(!checkoutForm.checkValidity()){ checkoutForm.reportValidity(); return; }
      if(!lines.length){ showToast(T('toast_cart_empty', 'Your cart is empty \u2014 add a saree first.')); return; }

      function val(id){ const el = document.getElementById(id); return el ? el.value.trim() : ''; }
      const btn = document.getElementById('placeOrder');
      const originalLabel = btn ? btn.innerHTML : '';
      const items = lines.map(function(l){ return { id: l.p.id, qty: l.qty, price: l.p.price }; });
      const subtotal = lines.reduce(function(n, l){ return n + l.p.price * l.qty; }, 0);
      const payload = {
        name:       val('coName'),
        phone:      val('coPhone'),
        email:      val('coEmail'),
        address:    val('coAddr'),
        pay_method: val('coPay') || 'cod',
        items:      items
      };

      function showDone(ref, billUrl){
        sessionStorage.removeItem('sringaarBuyNow');
        cart = [];
        try{ localStorage.removeItem(LS_CART); }catch(err){}
        setBadge();
        checkoutForm.hidden = true;
        const sum = document.getElementById('orderSummary');
        if(sum) sum.hidden = true;
        const refEl = document.getElementById('odRef');
        if(refEl && ref){ refEl.textContent = 'Order reference: ' + ref; refEl.hidden = false; }
        // Signed link to the printable bill, returned by the order APIs.
        const billWrap = document.getElementById('odBill');
        const billLink = document.getElementById('odBillLink');
        if(billWrap && billLink){
          if(billUrl){
            billLink.setAttribute('href', billUrl);
            billWrap.hidden = false;
          } else {
            billWrap.hidden = true;
          }
        }
        const done = document.getElementById('orderDone');
        done.hidden = false;
        done.scrollIntoView({ behavior: 'smooth', block: 'center' });
        showToast(T('toast_order_done', 'Order placed successfully!'));
      }

      function showError(msg){
        if(btn){ btn.disabled = false; btn.innerHTML = originalLabel; }
        showToast(msg || T('toast_order_failed', 'Could not place the order. Please try again.'));
      }

      if(btn){ btn.disabled = true; btn.innerHTML = 'PLACING ORDER\u2026'; }

      /* --- Online payment: server-created Razorpay order + signature-verified capture --- */
      if(payload.pay_method === 'razorpay'){
        postJson('/api/razorpay/create-order', {
          name: payload.name,
          currency: 'INR',
          amount: Math.max(1, Math.round(subtotal * 100)), // paise; the server recalculates
          items: items
        }).then(function(res){
          if(!res.ok || !res.data.order_id){
            return showError(orderError(res.data));
          }
          return loadRazorpay().then(function(){
            const rzp = new window.Razorpay({
              key: res.data.key_id,
              amount: res.data.amount,
              currency: res.data.currency,
              name: 'Sringaar',
              description: 'Handwoven saree order',
              order_id: res.data.order_id,
              prefill: { name: payload.name, email: payload.email, contact: payload.phone },
              notes: { address: payload.address },
              theme: { color: '#d6b656' },
              handler: function(resp){
                postJson('/api/razorpay/capture', {
                  razorpay_payment_id: resp.razorpay_payment_id,
                  razorpay_order_id:   resp.razorpay_order_id,
                  razorpay_signature:  resp.razorpay_signature,
                  name:    payload.name,
                  phone:   payload.phone,
                  email:   payload.email,
                  address: payload.address,
                  items:   items,
                  pay_method: 'razorpay'
                }).then(function(cap){
                  if(cap.ok && cap.data.success){ showDone(cap.data.order_reference, cap.data.bill_url); }
                  else { showError(orderError(cap.data)); }
                }).catch(function(){ showError('Payment went through but we could not save the order. Please contact us.'); });
              },
              modal: { ondismiss: function(){ showError('Payment cancelled.'); } }
            });
            rzp.open();
          }).catch(function(){ showError('Could not open the payment window. Please try again.'); });
        }).catch(function(){ showError('Network error \u2014 please try again.'); });
        return;
      }

      /* --- COD / UPI / Card: recorded on the server, owner + shopper emailed --- */
      postJson('/api/orders', payload).then(function(res){
        if(res.ok && res.data.success){ showDone(res.data.order_reference, res.data.bill_url); }
        else { showError(orderError(res.data)); }
      }).catch(function(){ showError('Network error \u2014 please try again.'); });
    });
  }

  /* ---------- nav category/collection dropdowns ---------- */
  document.querySelectorAll('.nav-drop-btn').forEach(function(btn){
    btn.addEventListener('click', function(e){
      e.preventDefault();
      const drop = btn.closest('.nav-drop');
      const isOpen = drop.classList.contains('open');
      document.querySelectorAll('.nav-drop.open').forEach(function(d){ d.classList.remove('open'); });
      if(!isOpen) drop.classList.add('open');
    });
  });
  document.addEventListener('click', function(e){
    if(!e.target.closest('.nav-drop')) document.querySelectorAll('.nav-drop.open').forEach(function(d){ d.classList.remove('open'); });
  });

  /* ---------- header search icon toggle ---------- */
  const searchToggle = document.getElementById('searchToggle');
  const searchPanel = document.getElementById('searchPanel');
  if(searchToggle && searchPanel){
    searchToggle.addEventListener('click', function(e){
      e.stopPropagation();
      searchPanel.classList.toggle('open');
      if(searchPanel.classList.contains('open')){
        const inp = searchPanel.querySelector('input');
        if(inp) setTimeout(function(){ inp.focus(); }, 150);
      }
    });
    document.addEventListener('click', function(e){
      if(!e.target.closest('.search-panel') && !e.target.closest('#searchToggle')) searchPanel.classList.remove('open');
    });
  }

  /* ---------- mobile menu ---------- */
  const burger = document.getElementById('burger');
  if(burger){
    burger.addEventListener('click', function(){
      document.body.classList.toggle('nav-open');
    });
  }
  document.querySelectorAll('#nav a').forEach(function(a){
    a.addEventListener('click', function(){ document.body.classList.remove('nav-open'); });
  });

  /* ---------- shared helpers ---------- */
  function esc(s){ return String(s).replace(/[&<>"]/g, function(c){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]; }); }

  /* ---------- persistent wishlist ---------- */
  let wishlist = [];
  try{ wishlist = JSON.parse(localStorage.getItem('sringaarWish') || '[]'); }catch(e){ wishlist = []; }
  const wishBadges = Array.from(document.querySelectorAll('.wish-badge'));
  function renderWishBadges(){
    wishBadges.forEach(function(b){ b.textContent = wishlist.length; });
  }
  function saveWish(){
    try{ localStorage.setItem('sringaarWish', JSON.stringify(wishlist)); }catch(e){}
    renderWishBadges();
  }
  renderWishBadges();
  function bindFav(f){
    const card = f.closest('.prod-card');
    const id = card ? card.dataset.id : null;
    if(id && wishlist.indexOf(id) !== -1) f.classList.add('on');
    f.addEventListener('click', function(e){
      e.stopPropagation();
      f.classList.toggle('on');
      const on = f.classList.contains('on');
      if(id){
        if(on){ if(wishlist.indexOf(id) === -1) wishlist.push(id); }
        else wishlist = wishlist.filter(function(x){ return x !== id; });
        saveWish();
      }
      showToast(on ? T('toast_added_wish', 'Added to wishlist') : T('toast_removed_wish', 'Removed from wishlist'));
    });
  }
  document.querySelectorAll('.fav').forEach(bindFav);

  /* ---------- card ribbons + price count-up ---------- */
  if(typeof PRODUCTS !== 'undefined'){
    document.querySelectorAll('.prod-card[data-id]').forEach(function(card){
      const p = PRODUCTS.find(function(x){ return x.id === card.dataset.id; });
      if(!p) return;
      const photo = card.querySelector('.prod-photo');
      if(photo && p.badge && !photo.querySelector('.ribbon')){
        const r = document.createElement('span');
        r.className = 'ribbon'; r.textContent = p.badge;
        photo.appendChild(r);
      }
      const priceEl = card.querySelector('.price');
      if(priceEl && !RM && 'IntersectionObserver' in window && !priceEl.dataset.counted){
        priceEl.dataset.counted = '1';
        const target = p.price;
        const io = new IntersectionObserver(function(en){
          if(!en[0].isIntersecting) return;
          io.disconnect();
          const dur = 900, t0 = performance.now();
          (function tick(now){
            const k = Math.min(1, (now - t0) / dur);
            const eased = 1 - Math.pow(1 - k, 3);
            priceEl.textContent = fmtPrice(Math.round(target * eased));
            if(k < 1) requestAnimationFrame(tick);
          })(t0);
        }, {threshold:.4});
        io.observe(priceEl);
      }
    });
  }

  /* ---------- search with live suggestions ---------- */
  const searchBox = document.querySelector('.search');
  if(searchBox && typeof PRODUCTS !== 'undefined'){
    const input = searchBox.querySelector('input');
    const sug = document.getElementById('searchSuggest');
    let hlIdx = -1;
    function closeSug(){ sug.classList.remove('open'); hlIdx = -1; }
    function renderSug(list){
      if(!list.length){
        sug.innerHTML = '<div class="sg-empty">No sarees found for &ldquo;' + esc(input.value) + '&rdquo;</div>';
      } else {
        sug.innerHTML = list.map(function(p){
          return '<div class="sg-item" data-id="' + p.id + '">' +
            '<img src="' + p.img + '" alt="">' +
            '<div><div class="sg-name">' + esc(p.name) + '</div>' +
            '<div class="sg-meta">' + p.cat + ' \u00B7 \u2605 ' + p.rating + '</div></div>' +
            '<div class="sg-price">' + fmtPrice(p.price) + '</div>' +
          '</div>';
        }).join('');
      }
      sug.classList.add('open');
      hlIdx = -1;
    }
    function doSearch(){
      const q = input.value.trim().toLowerCase();
      if(q.length < 2){ closeSug(); return; }
      const list = PRODUCTS.filter(function(p){
        return p.name.toLowerCase().indexOf(q) !== -1 || p.cat.indexOf(q) !== -1 || p.fabric.toLowerCase().indexOf(q) !== -1;
      }).slice(0, 5);
      renderSug(list);
    }
    input.addEventListener('input', doSearch);
    input.addEventListener('focus', doSearch);
    input.addEventListener('keydown', function(e){
      const items = sug.querySelectorAll('.sg-item');
      if(!items.length) return;
      if(e.key === 'ArrowDown' || e.key === 'ArrowUp'){
        e.preventDefault();
        hlIdx = e.key === 'ArrowDown' ? Math.min(items.length - 1, hlIdx + 1) : Math.max(0, hlIdx - 1);
        items.forEach(function(it, i){ it.classList.toggle('hl', i === hlIdx); });
      } else if(e.key === 'Enter'){
        e.preventDefault();
        const pick = hlIdx >= 0 ? items[hlIdx] : items[0];
        if(pick) window.location.href = '/product/' + encodeURIComponent(pick.dataset.id);
      } else if(e.key === 'Escape'){ closeSug(); }
    });
    sug.addEventListener('click', function(e){
      const item = e.target.closest('.sg-item');
      if(item) window.location.href = '/product/' + encodeURIComponent(item.dataset.id);
    });
    document.addEventListener('click', function(e){
      if(!e.target.closest('.search')) closeSug();
    });
  }

  /* ---------- announcement bar dismiss ---------- */
  const announceBar = document.getElementById('announceBar');
  if(announceBar){
    if(localStorage.getItem('sringaarAnnounce') === 'off') announceBar.classList.add('hidden');
    const ax = document.getElementById('announceX');
    if(ax) ax.addEventListener('click', function(){
      announceBar.classList.add('hidden');
      localStorage.setItem('sringaarAnnounce', 'off');
    });
  }

  /* ---------- REAL CART: line items in localStorage + slide-out drawer ---------- */
  const LS_CART = 'sringaarCartItems';
  let cart = [];
  try{ cart = JSON.parse(localStorage.getItem(LS_CART) || '[]'); }catch(e){ cart = []; }
  if(!Array.isArray(cart)) cart = [];

  function cartCount(){ return cart.reduce(function(n, l){ return n + l.qty; }, 0); }
  function cartTotal(){ return cart.reduce(function(n, l){ const p = PRODUCTS.find(function(x){ return x.id === l.id; }); return n + (p ? p.price * l.qty : 0); }, 0); }

  const badges = Array.from(document.querySelectorAll('.cart-badge'));
  function setBadge(){
    const n = cartCount();
    badges.forEach(function(b){
      b.textContent = n;
      b.classList.remove('pop'); void b.offsetWidth; b.classList.add('pop');
    });
  }
  function saveCart(){
    try{ localStorage.setItem(LS_CART, JSON.stringify(cart)); }catch(e){}
    setBadge();
    renderDrawer();
  }

  /* ---------- cart drawer ---------- */
  let drawerEl = null, drawerItems = null, drawerFoot = null;
  function buildDrawer(){
    if(document.getElementById('cartDrawer')) return;
    const overlay = document.createElement('div');
    overlay.className = 'cart-overlay'; overlay.id = 'cartOverlay';
    drawerEl = document.createElement('aside');
    drawerEl.className = 'cart-drawer'; drawerEl.id = 'cartDrawer';
    drawerEl.setAttribute('aria-label', 'Shopping cart');
    drawerEl.innerHTML =
      '<div class="cd-head"><div><h3>' + esc(T('cart_title', 'Your Cart')) + '</h3><span class="cd-count" id="cdCount"></span></div>' +
      '<button class="cd-x" id="cdClose" aria-label="Close cart">\u00D7</button></div>' +
      '<div class="cd-items" id="cdItems"></div>' +
      '<div class="cd-foot" id="cdFoot"></div>';
    document.body.appendChild(overlay);
    document.body.appendChild(drawerEl);
    drawerItems = drawerEl.querySelector('#cdItems');
    drawerFoot = drawerEl.querySelector('#cdFoot');
    drawerEl.querySelector('#cdClose').addEventListener('click', closeDrawer);
    overlay.addEventListener('click', closeDrawer);
    document.addEventListener('keydown', function(e){ if(e.key === 'Escape' && drawerEl.classList.contains('open')) closeDrawer(); });
    drawerItems.addEventListener('click', function(e){
      const rm = e.target.closest('.cd-remove');
      if(rm){ removeFromCart(rm.dataset.id); return; }
      const inc = e.target.closest('.q-inc'), dec = e.target.closest('.q-dec');
      const row = e.target.closest('.cd-item');
      if(!row) return;
      if(inc) changeQty(row.dataset.id, 1);
      if(dec) changeQty(row.dataset.id, -1);
    });
  }
  function openDrawer(){
    buildDrawer();
    drawerEl.classList.add('open');
    document.getElementById('cartOverlay').classList.add('open');
    renderDrawer();
    document.body.style.overflow = 'hidden';
  }
  function closeDrawer(){
    if(!drawerEl) return;
    drawerEl.classList.remove('open');
    const ov = document.getElementById('cartOverlay');
    if(ov) ov.classList.remove('open');
    document.body.style.overflow = '';
  }
  function renderDrawer(){
    if(!drawerEl || !drawerEl.classList.contains('open')) return;
    const n = cartCount();
    drawerEl.querySelector('#cdCount').textContent = n ? n + (n > 1 ? ' items' : ' item') : '';
    if(!cart.length){
      drawerItems.innerHTML =
        '<div class="cd-empty">' +
          '<svg viewBox="0 0 24 24"><path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6 5 2H2"/><circle cx="9" cy="20" r="1.2"/><circle cx="17" cy="20" r="1.2"/></svg>' +
          '<b>' + esc(T('cart_empty_title', 'Your cart is empty')) + '</b>' +
          '<p>' + esc(T('cart_empty_text', 'Discover handwoven sarees from the looms of Banaras and Kanchipuram.')) + '</p>' +
          '<a class="btn-gold" href="' + esc(T('cart_empty_link', '/sarees')) + '" style="display:inline-flex">' + esc(T('cart_empty_cta', 'BROWSE SAREES')) + '</a>' +
        '</div>';
      drawerFoot.innerHTML = '';
      return;
    }
    drawerItems.innerHTML = cart.map(function(l){
      const p = PRODUCTS.find(function(x){ return x.id === l.id; });
      if(!p) return '';
      return '<div class="cd-item" data-id="' + p.id + '">' +
        '<img src="' + p.img + '" alt="' + esc(p.name) + '">' +
        '<div class="cd-info">' +
          '<span class="cd-name">' + esc(p.name) + '</span>' +
          '<span class="cd-price">' + fmtPrice(p.price) + '</span>' +
          '<div class="cd-row">' +
            '<span class="qty"><button class="q-dec" aria-label="Decrease">\u2212</button><span class="q-val">' + l.qty + '</span><button class="q-inc" aria-label="Increase">+</button></span>' +
            '<button class="cd-remove" data-id="' + p.id + '">' + esc(T('cart_remove', 'Remove')) + '</button>' +
          '</div>' +
        '</div></div>';
    }).join('');
    const total = cartTotal();
    const FREE_SHIP = parseFloat(T('cart_free_ship_threshold', '4999')) || 4999;
    const pct = Math.min(100, Math.round(total / FREE_SHIP * 100));
    const remain = FREE_SHIP - total;
    drawerFoot.innerHTML =
      '<div class="cd-freebar-label">' + (remain > 0 ? T('cart_free_bar_add', 'Add <b>{amount}</b> more for free express shipping \u2728').replace('{amount}', '<b>' + fmtPrice(remain) + '</b>') : '<b>' + esc(T('cart_free_bar_done', '\u2713 You\u2019ve unlocked free express shipping!')) + '</b>') + '</div>' +
      '<div class="cd-freebar"><i style="width:' + pct + '%"></i></div>' +
      '<div class="cd-sub"><span>' + esc(T('cart_subtotal', 'Subtotal')) + '</span><b>' + fmtPrice(total) + '</b></div>' +
      '<div class="cd-note">' + esc(T('cart_note', 'Shipping & taxes calculated at checkout \u00B7 COD available')) + '</div>' +
      '<button class="btn-gold" id="cdCheckout">' + esc(T('cart_checkout', 'CHECKOUT')) +
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>' +
      '</button>';
    drawerFoot.querySelector('#cdCheckout').addEventListener('click', function(){
      sessionStorage.removeItem('sringaarBuyNow');
      window.location.href = '/checkout';
    });
  }

  /* ---------- wishlist drawer ---------- */
  let wishEl = null, wishItems = null;
  function buildWishDrawer(){
    if(document.getElementById('wishDrawer')) return;
    const overlay = document.createElement('div');
    overlay.className = 'cart-overlay'; overlay.id = 'wishOverlay';
    wishEl = document.createElement('aside');
    wishEl.className = 'cart-drawer'; wishEl.id = 'wishDrawer';
    wishEl.setAttribute('aria-label', 'Wishlist');
    wishEl.innerHTML =
      '<div class="cd-head"><div><h3>' + esc(T('wish_title', 'Wishlist')) + '</h3><span class="cd-count" id="wdCount"></span></div>' +
      '<button class="cd-x" id="wdClose" aria-label="Close wishlist">\u00D7</button></div>' +
      '<div class="cd-items" id="wdItems"></div>' +
      '<div class="cd-foot" id="wdFoot"></div>';
    document.body.appendChild(overlay);
    document.body.appendChild(wishEl);
    wishItems = wishEl.querySelector('#wdItems');
    wishEl.querySelector('#wdClose').addEventListener('click', closeWish);
    overlay.addEventListener('click', closeWish);
    document.addEventListener('keydown', function(e){ if(e.key === 'Escape' && wishEl.classList.contains('open')) closeWish(); });
    wishItems.addEventListener('click', function(e){
      const rm = e.target.closest('.cd-remove');
      if(rm){
        wishlist = wishlist.filter(function(x){ return x !== rm.dataset.id; });
        saveWish();
        renderWish();
        return;
      }
      const addBtn = e.target.closest('.cd-add');
      if(addBtn){ addToCart(addBtn.dataset.id, 1); return; }
      const card = e.target.closest('.wd-card');
      if(card) window.location.href = '/product/' + encodeURIComponent(card.dataset.id);
    });
  }
  function renderWish(){
    if(!wishEl || !wishEl.classList.contains('open')) return;
    wishEl.querySelector('#wdCount').textContent = wishlist.length ? wishlist.length + (wishlist.length > 1 ? ' sarees' : ' saree') : '';
    if(!wishlist.length){
      wishItems.innerHTML =
        '<div class="cd-empty">' +
          '<svg viewBox="0 0 24 24"><path d="M20.8 8.6c0 5-8.8 10-8.8 10s-8.8-5-8.8-10a4.6 4.6 0 0 1 8.8-2 4.6 4.6 0 0 1 8.8 2Z"/></svg>' +
          '<b>' + esc(T('wish_empty_title', 'Your wishlist is empty')) + '</b>' +
          '<p>' + esc(T('wish_empty_text', 'Tap the \u2665 on any saree to save it here for later.')) + '</p>' +
          '<a class="btn-gold" href="' + esc(T('cart_empty_link', '/sarees')) + '" style="display:inline-flex">' + esc(T('cart_empty_cta', 'BROWSE SAREES')) + '</a>' +
        '</div>';
      wishEl.querySelector('#wdFoot').innerHTML = '';
      return;
    }
    wishItems.innerHTML = wishlist.map(function(id){
      const p = PRODUCTS.find(function(x){ return x.id === id; });
      if(!p) return '';
      return '<div class="cd-item wd-card" data-id="' + p.id + '">' +
        '<img src="' + p.img + '" alt="' + esc(p.name) + '">' +
        '<div class="cd-info">' +
          '<span class="cd-name">' + esc(p.name) + '</span>' +
          '<span class="cd-price">' + fmtPrice(p.price) + '</span>' +
          '<div class="wd-row">' +
            '<button class="cd-add" data-id="' + p.id + '">' + esc(T('wish_add', 'ADD TO CART')) + '</button>' +
            '<button class="cd-remove" data-id="' + p.id + '">' + esc(T('cart_remove', 'Remove')) + '</button>' +
          '</div>' +
        '</div></div>';
    }).join('');
  }
  function openWish(){
    buildWishDrawer();
    wishEl.classList.add('open');
    document.getElementById('wishOverlay').classList.add('open');
    renderWish();
    document.body.style.overflow = 'hidden';
  }
  function closeWish(){
    if(!wishEl) return;
    wishEl.classList.remove('open');
    const ov = document.getElementById('wishOverlay');
    if(ov) ov.classList.remove('open');
    document.body.style.overflow = '';
  }
  document.querySelectorAll('.cart-wrap[title="Wishlist"], .wish-badge').forEach(function(w){
    const host = w.classList.contains('cart-wrap') ? w : w.closest('.cart-wrap');
    if(host && !host.dataset.wishBound){
      host.dataset.wishBound = '1';
      host.style.cursor = 'pointer';
      host.addEventListener('click', function(){ openWish(); });
    }
  });
  /* keep drawer + badges in sync when hearts toggle */
  /* keep wish drawer in sync: renderWish is called inside saveWish path via observer below */
  (function watchWishBadges(){
    const obs = new MutationObserver(function(){ renderWish(); });
    document.querySelectorAll('.wish-badge').forEach(function(b){ obs.observe(b, {childList:true, characterData:true, subtree:true}); });
  })();
  function addToCart(id, qty){
    if(qty && (qty instanceof Event || qty instanceof Element || (qty && qty.nodeType))) qty = 1; // guard: element passed instead of qty
    const n = parseInt(qty, 10); if(isNaN(n)) qty = 1; else qty = n;
    if(!id) id = null;
    const p = (typeof PRODUCTS !== 'undefined') ? PRODUCTS.find(function(x){ return x.id === id; }) : null;
    const line = cart.find(function(l){ return l.id === id; });
    if(line) line.qty += qty;
    else cart.push({ id: id, qty: qty });
    saveCart();
    if(p){
      showToast(p.name + ' ' + T('toast_added_cart', 'added to cart'), { label: T('toast_view_cart', 'View Cart'), onClick: openDrawer });
    } else {
      showToast(T('toast_added_cart', 'added to cart'), { label: T('toast_view_cart', 'View Cart'), onClick: openDrawer });
    }
  }
  function removeFromCart(id){
    cart = cart.filter(function(l){ return l.id !== id; });
    saveCart();
    showToast(T('toast_removed_cart', 'Removed from cart'));
  }
  function changeQty(id, delta){
    const line = cart.find(function(l){ return l.id === id; });
    if(!line) return;
    line.qty += delta;
    if(line.qty <= 0) cart = cart.filter(function(l){ return l.id !== id; });
    saveCart();
  }
  badges.forEach(function(b){ b.textContent = cartCount(); });
  document.querySelectorAll('.cart-hook').forEach(function(w){
    w.addEventListener('click', function(e){ e.preventDefault(); openDrawer(); });
  });
  document.querySelectorAll('.add').forEach(function(btn){
    btn.addEventListener('click', function(e){
      e.stopPropagation();
      flyToCart(btn);
      const card = btn.closest('.prod-card');
      addToCart(card ? card.dataset.id : null, 1);
    });
  });

  /* ---------- fly-to-cart animation ---------- */
  function flyToCart(sourceBtn){
    if(RM) return;
    try{
      const card = sourceBtn.closest('.prod-card');
      const img = card ? card.querySelector('.prod-photo img') : null;
      const target = document.querySelector('.cart-wrap');
      if(!img || !target) return;
      const ir = img.getBoundingClientRect();
      const tr = target.getBoundingClientRect();
      const fly = document.createElement('img');
      fly.src = img.src; fly.className = 'fly-img';
      fly.style.left = ir.left + 'px'; fly.style.top = ir.top + 'px';
      fly.style.width = ir.width + 'px'; fly.style.height = ir.height + 'px';
      document.body.appendChild(fly);
      void fly.offsetWidth;
      fly.style.left = (tr.left + tr.width / 2 - 16) + 'px';
      fly.style.top = (tr.top + tr.height / 2 - 22) + 'px';
      fly.style.width = '32px'; fly.style.height = '44px';
      fly.style.opacity = '0.25';
      setTimeout(function(){ fly.remove(); }, 850);
    }catch(e){ /* animation is cosmetic */ }
  }

  /* ---------- product card -> detail page (unless a control was clicked) ---------- */      document.querySelectorAll('.prod-card[data-id]').forEach(function(card){
    card.addEventListener('click', function(e){
      if(e.target.closest('.fav, .add, .qv-btn')) return;
      window.location.href = '/product/' + encodeURIComponent(card.dataset.id);
    });
  });

  /* ---------- quick view modal ---------- */
  const qvOverlay = document.getElementById('qvOverlay');
  if(qvOverlay && typeof PRODUCTS !== 'undefined'){
    let qvProduct = null;
    function openQV(p){
      qvProduct = p;
      document.getElementById('qvImg').src = p.large;
      document.getElementById('qvImg').alt = p.name;
      document.getElementById('qvCat').textContent = p.cat.toUpperCase() + ' ' + T('pdp_collection_suffix', 'COLLECTION');
      document.getElementById('qvName').textContent = p.name;
      document.getElementById('qvStars').textContent = '\u2605'.repeat(p.rating) + '\u2606'.repeat(5 - p.rating);
      document.getElementById('qvReviews').textContent = '(' + p.reviews + ' ' + T('pdp_reviews_suffix', 'reviews') + ')';
      document.getElementById('qvPrice').textContent = fmtPrice(p.price);
      document.getElementById('qvDesc').textContent = p.blurb + ' ' + p.desc;
      document.getElementById('qvFull').href = '/product/' + encodeURIComponent(p.id);
      qvOverlay.classList.add('open');
      qvOverlay.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    }
    function closeQV(){
      qvOverlay.classList.remove('open');
      qvOverlay.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }
    document.addEventListener('click', function(e){
      const btn = e.target.closest('.qv-btn');
      if(!btn) return;
      e.stopPropagation();
      const card = btn.closest('.prod-card');
      const p = PRODUCTS.find(function(x){ return x.id === card.dataset.id; });
      if(p) openQV(p);
    });
    document.getElementById('qvClose').addEventListener('click', closeQV);
    qvOverlay.addEventListener('click', function(e){ if(e.target === qvOverlay) closeQV(); });
    document.addEventListener('keydown', function(e){ if(e.key === 'Escape' && qvOverlay.classList.contains('open')) closeQV(); });
    document.getElementById('qvAdd').addEventListener('click', function(){
      if(qvProduct){ addToCart(qvProduct.id); openDrawer(); }
    });
    document.getElementById('qvBuy').addEventListener('click', function(){
      if(!qvProduct) return;
      sessionStorage.setItem('sringaarBuyNow', JSON.stringify({ id: qvProduct.id, qty: 1 }));      showToast(T('toast_going_checkout', 'Taking you to checkout \u2026'));        setTimeout(function(){ window.location.href = '/checkout'; }, 700);
    });
    document.querySelectorAll('.qv-size').forEach(function(s){
      s.addEventListener('click', function(){
        s.parentElement.querySelectorAll('.qv-size').forEach(function(x){ x.classList.remove('on'); });
        s.classList.add('on');
      });
    });
  }

  /* ---------- festive sale countdown (home) ---------- */
  const saleTimer = document.getElementById('saleTimer');
  if(saleTimer){
    let deadline = parseInt(sessionStorage.getItem('sringaarSaleEnds') || '0', 10);
    if(!deadline || deadline < Date.now()){
      deadline = Date.now() + (26 * 3600 + 14 * 60 + 33) * 1000;
      try{ sessionStorage.setItem('sringaarSaleEnds', String(deadline)); }catch(e){}
    }
    const hEl = document.getElementById('stH'), mEl = document.getElementById('stM'), sEl = document.getElementById('stS');
    function tickSale(){
      let left = Math.max(0, Math.floor((deadline - Date.now()) / 1000));
      const h = Math.floor(left / 3600), m = Math.floor((left % 3600) / 60), s = left % 60;
      hEl.textContent = String(h).padStart(2, '0');
      mEl.textContent = String(m).padStart(2, '0');
      sEl.textContent = String(s).padStart(2, '0');
    }
    tickSale();
    setInterval(tickSale, 1000);
  }

  /* ---------- testimonials slider (home) ---------- */
  const testiTrack = document.getElementById('testiTrack');
  if(testiTrack){
    const slides = Array.from(testiTrack.querySelectorAll('.testi'));
    const dotsWrap = document.getElementById('testiDots');
    let ti = 0, tTimer;
    slides.forEach(function(_, i){
      const d = document.createElement('button');
      d.setAttribute('aria-label', 'Testimonial ' + (i + 1));
      d.addEventListener('click', function(){ goT(i); autoT(); });
      dotsWrap.appendChild(d);
    });
    const dots = Array.from(dotsWrap.children);
    function goT(n){
      slides[ti].classList.remove('is-active');
      dots[ti].classList.remove('on');
      ti = (n + slides.length) % slides.length;
      slides[ti].classList.add('is-active');
      dots[ti].classList.add('on');
    }
    function autoT(){ clearInterval(tTimer); tTimer = setInterval(function(){ goT(ti + 1); }, 6000); }
    document.getElementById('testiNext').addEventListener('click', function(){ goT(ti + 1); autoT(); });
    document.getElementById('testiPrev').addEventListener('click', function(){ goT(ti - 1); autoT(); });
    goT(0); autoT();
  }

  /* ---------- product detail page ----------
     The PDP markup is server-rendered in resources/views/product.blade.php so the
     product name, price, description and specs are present in the initial HTML for
     crawlers. Everything below only wires up interaction. */
  const pdWrap = document.getElementById('pdWrap');
  if(pdWrap){
    // Laravel injects window.SR_PRODUCT_ID; the legacy static page used ?id=.
    const pid = window.SR_PRODUCT_ID || new URLSearchParams(window.location.search).get('id');
    const prod = (typeof PRODUCTS !== 'undefined') ? PRODUCTS.find(function(p){ return p.id === pid; }) : null;
    const pdId = (prod && prod.id) || pid;

    const pdAddBtn = document.getElementById('pdAdd');
    if(pdAddBtn) pdAddBtn.addEventListener('click', function(e){
      flyToCart(e.target);
      addToCart(pdId, 1);
    });
    const buyNowBtn = document.getElementById('buyNow');
    if(buyNowBtn) buyNowBtn.addEventListener('click', function(){
      sessionStorage.setItem('sringaarBuyNow', JSON.stringify({ id: pdId, qty: 1 }));
      showToast(T('toast_going_checkout', 'Taking you to checkout \u2026'));
      setTimeout(function(){ window.location.href = '/checkout'; }, 900);
    });

      /* gallery: thumbs + zoom + lightbox */
      const main = document.getElementById('pdImg');
      const mainWrap = document.getElementById('pdMain');
      const thumbs = document.getElementById('pdThumbs');
      thumbs.querySelectorAll('button').forEach(function(b){
        b.addEventListener('click', function(){
          thumbs.querySelectorAll('button').forEach(function(x){ x.classList.remove('on'); });
          b.classList.add('on');
          main.src = b.dataset.src;
          main.classList.remove('swap-in'); void main.offsetWidth; main.classList.add('swap-in');
        });
      });
      /* hover zoom: origin follows cursor */
      if(FINE){
        mainWrap.addEventListener('mousemove', function(e){
          const r = mainWrap.getBoundingClientRect();
          const zx = ((e.clientX - r.left) / r.width * 100).toFixed(1);
          const zy = ((e.clientY - r.top) / r.height * 100).toFixed(1);
          main.style.setProperty('--zx', zx + '%');
          main.style.setProperty('--zy', zy + '%');
        });
      }
      /* lightbox */
      const gallerySrcs = Array.from(thumbs.querySelectorAll('button')).map(function(b){ return b.dataset.src; });
      let lbIdx = 0;
      function openLB(){
        let lb = document.getElementById('lbOverlay');
        if(!lb){
          lb = document.createElement('div');
          lb.className = 'lb-overlay'; lb.id = 'lbOverlay';
          lb.innerHTML = '<button class="lb-x" aria-label="Close">\u00D7</button>' +
            '<button class="lb-arrow left" aria-label="Previous">\u2039</button>' +
            '<img id="lbImg" src="" alt="">' +
            '<button class="lb-arrow right" aria-label="Next">\u203A</button>';
          document.body.appendChild(lb);
          lb.addEventListener('click', function(e){
            if(e.target === lb || e.target.closest('.lb-x')) closeLB();
          });
          lb.querySelector('.lb-arrow.left').addEventListener('click', function(){ stepLB(-1); });
          lb.querySelector('.lb-arrow.right').addEventListener('click', function(){ stepLB(1); });
          document.addEventListener('keydown', function(e){
            if(!lb.classList.contains('open')) return;
            if(e.key === 'Escape') closeLB();
            if(e.key === 'ArrowLeft') stepLB(-1);
            if(e.key === 'ArrowRight') stepLB(1);
          });
        }
        lbIdx = gallerySrcs.indexOf(main.src);
        if(lbIdx < 0) lbIdx = 0;
        lb.querySelector('#lbImg').src = gallerySrcs[lbIdx];
        lb.classList.add('open');
        document.body.style.overflow = 'hidden';
      }
      function closeLB(){
        const lb = document.getElementById('lbOverlay');
        if(lb){ lb.classList.remove('open'); document.body.style.overflow = ''; }
      }
      function stepLB(d){
        lbIdx = (lbIdx + d + gallerySrcs.length) % gallerySrcs.length;
        const lb = document.getElementById('lbOverlay');
        if(lb) lb.querySelector('#lbImg').src = gallerySrcs[lbIdx];
      }
      mainWrap.addEventListener('click', openLB);

      /* recently viewed */
      try{
        const KEY = 'sringaarRecent';
        let recent = JSON.parse(localStorage.getItem(KEY) || '[]');
        recent = recent.filter(function(x){ return x && x.id && x.id !== pdId; });
        recent.unshift({ id: pdId, at: Date.now() });
        localStorage.setItem(KEY, JSON.stringify(recent.slice(0, 8)));
        const others = recent.filter(function(r){ return r.id !== pdId; })
          .map(function(r){ return PRODUCTS.find(function(p){ return p.id === r.id; }); }).filter(Boolean).slice(0, 6);
        if(others.length){
          const sec = document.createElement('section');
          sec.className = 'rv-sec';
          sec.innerHTML = '<div class="wrap"><h3 class="rv-title">' + esc(T('pdp_recent_title', 'Recently Viewed')) + '</h3><div class="rv-track">' +
            others.map(function(p){
              return '<div class="rv-card" data-id="' + p.id + '">' +
                '<div class="rv-photo"><img src="' + p.img + '" alt="' + esc(p.name) + '" loading="lazy"></div>' +
                '<b>' + esc(p.name) + '</b>' +
                '<span class="rv-price">' + fmtPrice(p.price) + '</span>' +
              '</div>';
            }).join('') + '</div></div>';
          const relSec = document.querySelector('.pd-related');
          if(relSec) relSec.parentElement.insertBefore(sec, relSec);
          sec.querySelectorAll('.rv-card').forEach(function(card){
            card.addEventListener('click', function(){
              window.location.href = '/product/' + encodeURIComponent(card.dataset.id);
            });
          });
        }
      }catch(e){ /* localStorage optional */ }

      /* Related products are rendered server-side in the Blade view, so the
         links are already in the HTML — nothing to build here. */
  }

  function bindDynamicCardEvents(scope){
    scope.querySelectorAll('.add').forEach(function(btn){
      btn.addEventListener('click', function(e){
        e.stopPropagation();
        flyToCart(btn);
        const card = btn.closest('.prod-card');
        addToCart(card ? card.dataset.id : null, 1);
      });
    });
    scope.querySelectorAll('.fav').forEach(bindFav);
    /* ribbons + quick view trigger for JS-rendered cards (uses event delegation, nothing extra needed) */
    scope.querySelectorAll('.prod-card[data-id]').forEach(function(card){
      if(typeof PRODUCTS === 'undefined') return;
      const p = PRODUCTS.find(function(x){ return x.id === card.dataset.id; });
      if(p && p.badge){
        const photo = card.querySelector('.prod-photo');
        if(photo && !photo.querySelector('.ribbon')){
          const r = document.createElement('span');
          r.className = 'ribbon'; r.textContent = p.badge;
          photo.appendChild(r);
        }
      }
      card.addEventListener('click', function(e){
        if(e.target.closest('.fav, .add, .qv-btn')) return;
        window.location.href = '/product/' + encodeURIComponent(card.dataset.id);
      });
    });
  }

  /* ---------- size & blouse guide modal (delegated: works on any page) ---------- */
  document.addEventListener('click', function(e){
    const trigger = e.target.closest('#sgOpen, .sg-guide-link');
    if(!trigger) return;
    e.preventDefault();
    let sg = document.getElementById('sgOverlay');
    if(!sg){
      sg = document.createElement('div');
      sg.className = 'sg-overlay'; sg.id = 'sgOverlay';
      sg.setAttribute('aria-hidden', 'true');
      sg.innerHTML =
        '<div class="sg-modal" role="dialog" aria-modal="true" aria-label="Size and blouse guide">' +
          '<button class="qv-x" id="sgClose" aria-label="Close">\u00D7</button>' +
          '<h3>' + esc(T('size_guide_title', 'Size & Blouse Guide')) + '</h3>' +
          '<p class="sg-lead">' + esc(T('size_guide_lead', 'Saree lengths are standard \u2014 the blouse piece is what you get stitched.')) + '</p>' +
          '<table class="sg-table"><thead><tr><th>Blouse Size</th><th>Bust (in)</th><th>Waist (in)</th><th>Blouse piece needed</th></tr></thead><tbody>' +
            Tlines('size_guide_table', 'XS | 30\u201332 | 24\u201326 | 0.7 m\nS | 32\u201334 | 26\u201328 | 0.8 m\nM | 34\u201336 | 28\u201330 | 0.8 m\nL | 36\u201338 | 30\u201332 | 0.9 m\nXL | 38\u201340 | 32\u201334 | 0.9 m\nXXL | 40\u201342 | 34\u201336 | 1.0 m').map(function(row){
              return '<tr>' + row.split('|').map(function(cell){ return '<td>' + esc(cell.trim()) + '</td>'; }).join('') + '</tr>';
            }).join('') +
          '</tbody></table>' +
          '<div class="sg-tips">' +
            Tlines('size_guide_tips', 'All sarees include an unstitched blouse piece matching the fabric.\nBetween sizes? Always size up \u2014 tailors can take in, but letting out is limited by seam allowance.\nMeasure over the inner wear you\u2019ll actually drape with, and keep the tape parallel to the floor.').map(function(tip){
              return '<div><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><polyline points="20 6 9 17 4 12"/></svg><span>' + esc(tip) + '</span></div>';
            }).join('') +
          '</div>' +
        '</div>';
      document.body.appendChild(sg);
      sg.addEventListener('click', function(ev){
        if(ev.target === sg || ev.target.closest('#sgClose')) closeSG();
      });
      document.addEventListener('keydown', function(ev){
        if(ev.key === 'Escape' && sg.classList.contains('open')) closeSG();
      });
    }
    function openSG(){ sg.classList.add('open'); sg.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden'; }
    function closeSG(){ sg.classList.remove('open'); sg.setAttribute('aria-hidden', 'true'); document.body.style.overflow = ''; }
    openSG();
  });

  /* ---------- footer "Size & Fabric Guide" link opens the same modal ---------- */
  document.querySelectorAll('.foot-col a, .foot-col-news a').forEach(function(a){
    if(/size/i.test(a.textContent)) a.classList.add('sg-guide-link');
  });
  function bindNewsForm(id){
    const form = document.getElementById(id);
    if(!form || form.dataset.bound) return;
    form.dataset.bound = '1';
    form.addEventListener('submit', function(e){
      e.preventDefault();
      form.reset();
      showToast(T('news_done', 'Welcome to the Circle! Your 10% code is on its way \u2728'));
    });
  }
  bindNewsForm('newsForm');
  bindNewsForm('newsBandForm');

  /* ---------- contact form ---------- */
  const contactForm = document.getElementById('contactForm');
  if(contactForm){
    contactForm.addEventListener('submit', function(e){
      e.preventDefault();
      if(!contactForm.checkValidity()){ contactForm.reportValidity(); return; }
      contactForm.reset();
      showToast(T('contact_done', 'Message sent! We\u2019ll reply within a day.'));
    });
  }

  /* ---------- sarees page: category filter + sort + price range ---------- */
  const filterBar = document.querySelector('.filter-bar');
  if(filterBar){
    const chips = filterBar.querySelectorAll('.chip');
    const grid = document.querySelector('.prod-grid');
    const cards = Array.from(grid.querySelectorAll('.prod-card'));
    const noResults = document.querySelector('.no-results');
    let activeFilter = 'all';

    const controls = document.querySelector('.shop-controls');
    if(controls && !controls.querySelector('.sort-wrap')){
      const maxPrice = Math.max.apply(null, PRODUCTS.map(function(p){ return p.price; }));
      const minPrice = Math.min.apply(null, PRODUCTS.map(function(p){ return p.price; }));
      controls.innerHTML =
        '<span class="shop-results">Showing <b id="shopCount"></b> sarees</span>' +
        '<div class="shop-tools">' +
          '<div class="price-wrap"><label>Up to</label><div class="price-range">' +
            '<input type="range" id="priceRange" min="' + minPrice + '" max="' + maxPrice + '" step="100" value="' + maxPrice + '">' +
            '<span class="pr-val" id="priceVal"></span></div></div>' +
          '<div class="sort-wrap"><label for="sortSel">Sort</label>' +
            '<select class="sort-select" id="sortSel">' +
              '<option value="featured">Featured</option>' +
              '<option value="price-asc">Price: Low to High</option>' +
              '<option value="price-desc">Price: High to Low</option>' +
              '<option value="rating">Top Rated</option>' +
              '<option value="reviews">Most Reviewed</option>' +
            '</select></div>' +
        '</div>';
      const range = controls.querySelector('#priceRange');
      const priceVal = controls.querySelector('#priceVal');
      const sortSel = controls.querySelector('#sortSel');
      let priceCap = maxPrice;
      function paintRange(){
        const pct = ((range.value - range.min) / (range.max - range.min)) * 100;
        range.style.setProperty('--fill', pct + '%');
        priceVal.textContent = fmtPrice(parseInt(range.value, 10));
      }
      function applyView(){
        let view = cards.filter(function(card){
          const p = PRODUCTS.find(function(x){ return x.id === card.dataset.id; });
          const catOk = activeFilter === 'all' || card.dataset.cat === activeFilter;
          const priceOk = !p || p.price <= priceCap;
          return catOk && priceOk;
        });
        const bySort = {
          'price-asc': function(a, b){ const pa = PRODUCTS.find(function(x){ return x.id === a.dataset.id; }) || {price:0}; const pb = PRODUCTS.find(function(x){ return x.id === b.dataset.id; }) || {price:0}; return pa.price - pb.price; },
          'price-desc': function(a, b){ const pa = PRODUCTS.find(function(x){ return x.id === a.dataset.id; }) || {price:0}; const pb = PRODUCTS.find(function(x){ return x.id === b.dataset.id; }) || {price:0}; return pb.price - pa.price; },
          'rating': function(a, b){ const ra = PRODUCTS.find(function(x){ return x.id === a.dataset.id; }) || {rating:0}; const rb = PRODUCTS.find(function(x){ return x.id === b.dataset.id; }) || {rating:0}; return rb.rating - ra.rating || rb.reviews - ra.reviews; },
          'reviews': function(a, b){ const ra = PRODUCTS.find(function(x){ return x.id === a.dataset.id; }) || {reviews:0}; const rb = PRODUCTS.find(function(x){ return x.id === b.dataset.id; }) || {reviews:0}; return rb.reviews - ra.reviews; }
        };
        if(bySort[sortSel.value]) view = view.slice().sort(bySort[sortSel.value]);
        cards.forEach(function(card){ card.hidden = true; });
        view.forEach(function(card){ grid.appendChild(card); card.hidden = false; });
        const cnt = controls.querySelector('#shopCount');
        if(cnt) cnt.textContent = view.length;
        if(noResults) noResults.hidden = view.length > 0;
      }
      range.addEventListener('input', function(){ priceCap = parseInt(range.value, 10); paintRange(); applyView(); });
      sortSel.addEventListener('change', applyView);
      paintRange();
      applyView();
      window.__applyShopView = applyView;
    }

    /* Category filtering is URL-driven: the chips are real links to
       /sarees?cat=<slug>, the server renders only that category's products,
       and ?cat= keeps the shop shareable and bookmarkable. We only read it
       back here so the sort + price controls keep respecting the category. */
    function activeFilterFromUrl(){
      const cat = new URLSearchParams(window.location.search).get('cat');
      if(cat) return cat;
      const on = filterBar.querySelector('.chip.active');
      return (on && on.dataset.filter) || 'all';
    }

    function runFilter(){
      if(window.__applyShopView){ window.__applyShopView(); return; }
      let visible = 0;
      cards.forEach(function(card){
        const show = activeFilter === 'all' || card.dataset.cat === activeFilter;
        card.hidden = !show;
        if(show) visible++;
      });
      if(noResults) noResults.hidden = visible > 0;
    }

    activeFilter = activeFilterFromUrl();
    runFilter();
  }

  /* ---------- scroll ticker: progress, sticky, parallax ---------- */
  const bar = document.getElementById('progressBar');
  const sticky = document.getElementById('stickyBar');
  const heroSec = document.querySelector('.hero');
  const heroMedia = document.getElementById('heroMedia');
  const heroCopy = document.getElementById('heroCopy');
  const fabricImg = document.getElementById('fabricImg');
  let ticking = false;
  let lastY = 0;
  function onScroll(){
    const y = window.scrollY || 0;
    /* sticky show/hide is cheap classList work — do it synchronously so it never misses a tick */
    if(sticky){
      const goingDown = y > lastY + 4;
      const goingUp = y < lastY - 4;
      if(y > 520){
        sticky.classList.add('show');
        /* hide only when scrolling down mid-page; always reveal near top or on scroll-up */
        if(goingDown && y > 720) sticky.classList.add('hide');
        else if(goingUp || y <= 720) sticky.classList.remove('hide');
      } else {
        sticky.classList.remove('show', 'hide');
      }
      lastY = y;
    }
    if(ticking) return;
    ticking = true;
    requestAnimationFrame(function(){
      ticking = false;
      const yy = window.scrollY || 0;
      const max = document.documentElement.scrollHeight - window.innerHeight;
      if(bar) bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, yy / max) : 0) + ')';
      if(!RM){
        if(heroSec && heroMedia && heroCopy){
          const hh = heroSec.offsetHeight;
          if(yy < hh + 100){
            heroMedia.style.transform = 'translate3d(0,' + (yy * 0.13) + 'px,0)';
            heroCopy.style.transform = 'translate3d(0,' + (yy * 0.16) + 'px,0)';
            heroCopy.style.opacity = Math.max(0, 1 - yy / 560);
          }
        }
        if(fabricImg && fabricImg.parentElement){
          const fr = fabricImg.parentElement.getBoundingClientRect();
          if(fr.top < window.innerHeight && fr.bottom > 0){
            const p = (fr.top + fr.height / 2 - window.innerHeight / 2) / window.innerHeight;
            fabricImg.style.transform = 'scale(1.18) translate3d(0,' + (p * -6) + '%,0)';
          }
        }
      }
    });
  }
  window.addEventListener('scroll', onScroll, {passive:true});
  window.addEventListener('resize', onScroll);
  onScroll();

  /* ---------- custom cursor ---------- */
  if(FINE && !RM && !window.matchMedia('(hover:none)').matches){
    document.documentElement.classList.add('custom-cursor');
    const ring = document.getElementById('cursor');
    const dot = document.getElementById('cursorDot');
    if(ring && dot){
    let mx = innerWidth / 2, my = innerHeight / 2, rx = mx, ry = my;
    document.addEventListener('mousemove', function(e){
      mx = e.clientX; my = e.clientY;
      dot.style.transform = 'translate(' + mx + 'px,' + my + 'px)';
    });
    (function loop(){
      rx += (mx - rx) * 0.16;
      ry += (my - ry) * 0.16;
      ring.style.transform = 'translate(' + rx + 'px,' + ry + 'px)';
      requestAnimationFrame(loop);
    })();
    document.addEventListener('mouseover', function(e){
      if(e.target.closest('a,button,input,.prod-card,.cat,.cart-wrap'))
        document.body.classList.add('cursor-on');
    });
    document.addEventListener('mouseout', function(e){
      if(e.target.closest('a,button,input,.prod-card,.cat,.cart-wrap'))
        document.body.classList.remove('cursor-on');
    });
    }
  }

  /* ---------- 3D tilt + shine on product cards ---------- */
  if(FINE && !RM){
    document.querySelectorAll('.prod-card').forEach(function(card){
      card.addEventListener('mousemove', function(e){
        const r = card.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5;
        const y = (e.clientY - r.top) / r.height - 0.5;
        card.style.transform = 'perspective(850px) rotateX(' + (-y * 8) + 'deg) rotateY(' + (x * 8) + 'deg) translateY(-8px)';
        card.style.setProperty('--mx', ((x + 0.5) * 100) + '%');
        card.style.setProperty('--my', ((y + 0.5) * 100) + '%');
      });
      card.addEventListener('mouseleave', function(){
        card.style.transform = '';
      });
    });

    /* ---------- magnetic buttons ---------- */
    document.querySelectorAll('.magnetic').forEach(function(el){
      el.addEventListener('mousemove', function(e){
        const r = el.getBoundingClientRect();
        const dx = e.clientX - (r.left + r.width / 2);
        const dy = e.clientY - (r.top + r.height / 2);
        el.style.transform = 'translate(' + dx * 0.22 + 'px,' + dy * 0.32 + 'px)';
      });
      el.addEventListener('mouseleave', function(){
        el.style.transform = '';
      });
    });
  }

  /* ---------- gold dust particles ---------- */
  if(!RM){
    try{
      const cv = document.getElementById('dust');
      const ctx = cv.getContext('2d');
      const dpr = Math.min(2, window.devicePixelRatio || 1);
      // soft glow sprite
      const sp = document.createElement('canvas'); sp.width = sp.height = 32;
      const sc = sp.getContext('2d');
      const g = sc.createRadialGradient(16,16,0,16,16,16);
      g.addColorStop(0,'rgba(243,226,184,1)');
      g.addColorStop(0.35,'rgba(201,162,75,.55)');
      g.addColorStop(1,'rgba(201,162,75,0)');
      sc.fillStyle = g; sc.fillRect(0,0,32,32);
      let W = 0, H = 0, parts = [], running = false;
      function resize(){
        const r = heroSec.getBoundingClientRect();
        W = r.width; H = r.height + 120;
        cv.width = W * dpr; cv.height = H * dpr;
        cv.style.width = W + 'px'; cv.style.height = H + 'px';
        ctx.setTransform(dpr,0,0,dpr,0,0);
      }
      function seed(){
        const n = W < 700 ? 26 : 55;
        parts = Array.from({length:n}, function(){
          return {
            x: Math.random() * W,
            y: Math.random() * H,
            r: 1 + Math.random() * 3.2,
            vy: 0.10 + Math.random() * 0.35,
            sway: Math.random() * Math.PI * 2,
            a: 0.15 + Math.random() * 0.5,
            tw: 0.5 + Math.random() * 1.5
          };
        });
      }
      resize(); seed();
      window.addEventListener('resize', function(){ resize(); seed(); });
      let t = 0;
      function frame(){
        if(!running) return;
        t++;
        ctx.clearRect(0,0,W,H);
        for(let i=0;i<parts.length;i++){
          const p = parts[i];
          p.y -= p.vy;
          if(p.y < -8){ p.y = H + 8; p.x = Math.random() * W; }
          const sx = p.x + Math.sin(t * 0.012 * p.tw + p.sway) * 14;
          const alpha = p.a * (0.65 + 0.35 * Math.sin(t * 0.03 * p.tw + p.sway));
          ctx.globalAlpha = Math.max(0, alpha);
          const s = p.r * 5;
          ctx.drawImage(sp, sx - s/2, p.y - s/2, s, s);
        }
        ctx.globalAlpha = 1;
        requestAnimationFrame(frame);
      }
      if('IntersectionObserver' in window){
        new IntersectionObserver(function(en){
          const vis = en[0].isIntersecting;
          if(vis && !running){ running = true; frame(); }
          else if(!vis){ running = false; }
        }, {threshold:0}).observe(heroSec);
      } else {
        running = true; frame();
      }
    }catch(e){ /* canvas optional */ }
  }

  /* ============================================================
     UPGRADE MODULE: mega menu, bottom nav, srcset/WebP,
     swipe gestures, image shimmer, deferred dust on mobile
     ============================================================ */

  /* ---------- mega menu: upgrade Category nav-drop into a full-width mega menu ---------- */
  (function megaInit(){
    const drops = document.querySelectorAll('.nav-drop');
    const catImgs = {
      kanjivaram: 'https://images.pexels.com/photos/31540068/pexels-photo-31540068.jpeg?auto=compress&cs=tinysrgb&w=320',
      banarasi: 'https://images.pexels.com/photos/32161001/pexels-photo-32161001.jpeg?auto=compress&cs=tinysrgb&w=320',
      chiffon: 'https://images.pexels.com/photos/35463259/pexels-photo-35463259.jpeg?auto=compress&cs=tinysrgb&w=320',
      georgette: 'https://images.pexels.com/photos/31302931/pexels-photo-31302931.jpeg?auto=compress&cs=tinysrgb&w=320',
      silk: 'https://images.pexels.com/photos/32806336/pexels-photo-32806336.jpeg?auto=compress&cs=tinysrgb&w=320',
      party: 'https://images.pexels.com/photos/30238565/pexels-photo-30238565.jpeg?auto=compress&cs=tinysrgb&w=320'
    };
    const catNames = {
      kanjivaram: 'Kanjivaram', banarasi: 'Banarasi', chiffon: 'Chiffon',
      georgette: 'Georgette', silk: 'Silk', party: 'Party Wear'
    };
    drops.forEach(function(drop){
      const btn = drop.querySelector('.nav-drop-btn');
      if(!btn || !/category/i.test(btn.textContent) || drop.dataset.mega) return;
      drop.dataset.mega = '1';
      drop.classList.add('has-mega');
      const oldMenu = drop.querySelector('.nav-drop-menu');
      const mega = document.createElement('div');
      mega.className = 'mega-menu';
      let cols = '';
      Object.keys(catImgs).forEach(function(cat){
        cols += '<div class="mega-col"><a href="/sarees">' +
          '<div class="mega-card"><img src="' + catImgs[cat] + '" alt="' + catNames[cat] + ' sarees" loading="lazy"><b>' + catNames[cat] + '</b></div>' +
          '</a></div>';
      });
      cols += '<div class="mega-col"><a href="/collections"><div class="mega-card mega-cta"><b>New Festive<br>Collection \u2192</b></div></a></div>';
      mega.innerHTML = cols;
      if(oldMenu) oldMenu.replaceWith(mega);
    });
  })();

  /* ---------- mobile bottom nav ---------- */
  (function bottomNavInit(){
    if(document.querySelector('.bottom-nav')) return;
    const page = (location.pathname.split('/').pop() || 'index.html').toLowerCase();
    const isProduct = /product\//.test(location.pathname) || /\?id=/.test(location.search);
    const nav = document.createElement('nav');
    nav.className = 'bottom-nav';
    nav.setAttribute('aria-label', 'Mobile navigation');
    function cls(f){ return f ? ' class="active"' : ''; }
    nav.innerHTML =
      '<a href="/"' + cls(page === '' || page === 'index.html' || isProduct) + '><svg viewBox="0 0 24 24"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>Home</a>' +
      '<a href="/sarees"' + cls(page === '/sarees' || page === '/collections') + '><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 12h18M12 3v18"/></svg>Shop</a>' +
      '<a href="#" id="bnSearch"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.6" y2="16.6"/></svg>Search</a>' +
      '<a href="#" id="bnWish"><svg viewBox="0 0 24 24"><path d="M20.8 8.6c0 5-8.8 10-8.8 10s-8.8-5-8.8-10a4.6 4.6 0 0 1 8.8-2 4.6 4.6 0 0 1 8.8 2Z"/></svg>Wishlist<span class="bn-badge" id="bnWishBadge" style="display:none">0</span></a>' +
      '<a href="#" id="bnCart"><svg viewBox="0 0 24 24"><path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6 5 2H2"/><circle cx="9" cy="20" r="1.2"/><circle cx="17" cy="20" r="1.2"/></svg>Cart<span class="bn-badge" id="bnCartBadge">0</span></a>';
    document.body.appendChild(nav);
    const searchBtn = nav.querySelector('#bnSearch');
    const toggle = document.getElementById('searchToggle');
    if(searchBtn) searchBtn.addEventListener('click', function(e){
      e.preventDefault();
      if(toggle) toggle.click();
      else window.location.href = '/sarees';
    });
    window.addEventListener('popstate', syncBottomBadges);
    window.addEventListener('storage', syncBottomBadges);
    document.addEventListener('keydown', function(e){
      if(e.key === 'Escape'){
        const open = document.querySelector('.cart-drawer.open, .mega-menu.open, .search-panel.open');
        if(open){ if(toggle) toggle.click(); return; }
      }
    });
    const wishBtn = nav.querySelector('#bnWish');
    if(wishBtn) wishBtn.addEventListener('click', function(e){
      e.preventDefault();
      const n = parseInt((document.querySelector('.wish-badge') || {}).textContent || '0', 10) || 0;
      showToast(n ? n + ' saree' + (n > 1 ? 's' : '') + ' in your wishlist' : 'Your wishlist is empty \u2014 tap the \u2665 on any saree');
    });
    const cartBtn = nav.querySelector('#bnCart');
    if(cartBtn) cartBtn.addEventListener('click', function(e){ e.preventDefault(); openDrawer(); });
    function syncBottomBadges(){
      const cb = nav.querySelector('#bnCartBadge');
      if(cb) cb.textContent = cartCount();
      const wb = nav.querySelector('#bnWishBadge');
      if(wb){
        const n = parseInt((document.querySelector('.wish-badge') || {}).textContent || '0', 10) || 0;
        wb.textContent = n; wb.style.display = n ? 'flex' : 'none';
      }
    }
    syncBottomBadges();
    const obs = new MutationObserver(syncBottomBadges);
    document.querySelectorAll('.wish-badge').forEach(function(b){ obs.observe(b, {childList:true, characterData:true}); });
  })();

  /* ---------- WebP + srcset for Pexels images ---------- */
  (function srcsetInit(){
    document.querySelectorAll('.prod-photo img, .cat-photo img, .edit-media img, .strip-item img').forEach(function(img){
      if(img.dataset.srcsetDone || !/images\.pexels\.com/.test(img.src)) return;
      img.dataset.srcsetDone = '1';
      const base = img.src.replace(/&w=\d+/, '');
      img.setAttribute('srcset',
        base + '&w=400&fm=webp 400w, ' +
        base + '&w=600&fm=webp 600w, ' +
        base + '&w=900&fm=webp 900w');
      img.setAttribute('sizes', '(max-width:700px) 45vw, (max-width:1100px) 30vw, 280px');
      img.src = base + '&w=600&fm=webp';
    });
  })();

  /* ---------- shimmer while images load ---------- */
  (function shimmerInit(){
    document.querySelectorAll('.prod-photo img, .cat-photo img, .edit-media img').forEach(function(img){
      if(img.complete) return;
      img.classList.add('skel-loading');
      img.addEventListener('load', function(){ img.classList.remove('skel-loading'); });
      img.addEventListener('error', function(){ img.classList.remove('skel-loading'); });
    });
  })();

  /* ---------- swipe gestures: hero slider + product gallery ---------- */
  (function swipeInit(){
    let x0 = null, y0 = null;
    function bind(el, onLeft, onRight){
      if(!el) return;
      el.addEventListener('touchstart', function(e){
        x0 = e.touches[0].clientX; y0 = e.touches[0].clientY;
      }, {passive:true});
      el.addEventListener('touchend', function(e){
        if(x0 === null) return;
        const dx = e.changedTouches[0].clientX - x0;
        const dy = e.changedTouches[0].clientY - y0;
        if(Math.abs(dx) > 48 && Math.abs(dx) > Math.abs(dy) * 1.4){
          if(dx < 0) onLeft(); else onRight();
        }
        x0 = y0 = null;
      }, {passive:true});
    }
    const hero = document.querySelector('.hero');
    if(hero){
      bind(hero,
        function(){ const b = document.getElementById('nextSlide'); if(b) b.click(); },
        function(){ const b = document.getElementById('prevSlide'); if(b) b.click(); });
    }
    const pdMain = document.getElementById('pdMain');
    if(pdMain){
      bind(pdMain,
        function(){ const th = document.querySelectorAll('#pdThumbs button'); for(let i = 0; i < th.length - 1; i++){ if(th[i].classList.contains('on')){ th[i + 1].click(); return; } } },
        function(){ const th = document.querySelectorAll('#pdThumbs button'); for(let i = 1; i < th.length; i++){ if(th[i].classList.contains('on')){ th[i - 1].click(); return; } } });
    }
  })();
})();
