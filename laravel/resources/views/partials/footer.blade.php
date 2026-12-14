<footer id="footer">
  <div class="wrap">
    <div class="foot-grid">
      <div class="foot-brand reveal">
        <span class="brand-text"><span class="mark">Sringaar</span><span class="tag">TRADITION MEETS TIMELESS BEAUTY</span></span>
        <p>{{ App\Models\Setting::get('footer_about', 'Handcrafted sarees from the looms of Banaras, Kanchipuram and beyond — delivered across India.') }}</p>
        <div class="socials">
          <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="#e8cf9a" stroke="none"/></svg></a>
          <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M14 8h3V4.5h-3c-2.2 0-4 1.8-4 4V11H7.5v3.5H10V21h3.5v-6.5h3l.5-3.5h-3.5V8.7c0-.4.3-.7.5-.7Z"/></svg></a>
          <a href="#" aria-label="WhatsApp"><svg viewBox="0 0 24 24"><path d="M20 12a8 8 0 0 1-11.9 7L4 20l1.1-3.9A8 8 0 1 1 20 12Z"/><path d="M9 9.5c.5 3 2.5 5 5.5 5.5l1-1.5 2 1c-.5 1.5-2 2-3.5 1.5-3-1-5.5-3.5-6.5-6.5C8 8.5 8.5 7 10 6.5l1 2Z"/></svg></a>
        </div>
      </div>
      <div class="foot-col reveal" style="--d:.1s">
        <h5>Shop</h5>
        @foreach(App\Models\Category::ordered()->take(4)->get() as $cat)
        <a href="{{ route('sarees') }}?cat={{ $cat->slug }}">{{ $cat->name }}</a>
        @endforeach
        <a href="{{ route('collections') }}">New Arrivals</a>
      </div>
      <div class="foot-col reveal" style="--d:.2s">
        <h5>Help</h5>
        <a href="#">Track Order</a>
        <a href="#">Shipping &amp; Returns</a>
        <a href="#">Size &amp; Fabric Guide</a>
        <a href="#">FAQs</a>
        <a href="{{ route('contact') }}">Contact Us</a>
      </div>
      <div class="foot-col news reveal" style="--d:.3s">
        <h5>Stay in Touch</h5>
        <p>Join our list for new drops, festive offers and styling stories.</p>
        <form id="newsForm">
          <input type="email" placeholder="Your email address" aria-label="Email address" required>
          <button type="submit">JOIN</button>
        </form>
      </div>
    </div>
    <div class="foot-bottom">
      <span>&copy; {{ date('Y') }} {{ App\Models\Setting::get('copyright_line', 'Sringaar. All rights reserved.') }}</span>
      <span class="pay"><span>UPI</span><span>Visa</span><span>Mastercard</span><span>COD</span></span>
    </div>
  </div>
</footer>
