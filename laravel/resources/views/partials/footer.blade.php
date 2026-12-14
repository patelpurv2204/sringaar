<footer id="footer">
  <div class="wrap">
    <div class="foot-grid">
      <div class="foot-brand reveal">
        <span class="brand-text"><span class="mark">Sringaar</span><span class="tag">{{ App\Models\Setting::text('brand_tagline') }}</span></span>
        <p>{{ App\Models\Setting::text('footer_about') }}</p>
        @php
          $socialIg = App\Models\Setting::text('social_instagram');
          $socialFb = App\Models\Setting::text('social_facebook');
          $socialWa = preg_replace('/\D/', '', App\Models\Setting::text('whatsapp_number'));
        @endphp
        <div class="socials">
          @if($socialIg)<a href="{{ $socialIg }}" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="#e8cf9a" stroke="none"/></svg></a>@endif
          @if($socialFb)<a href="{{ $socialFb }}" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M14 8h3V4.5h-3c-2.2 0-4 1.8-4 4V11H7.5v3.5H10V21h3.5v-6.5h3l.5-3.5h-3.5V8.7c0-.4.3-.7.5-.7Z"/></svg></a>@endif
          @if($socialWa)<a href="https://wa.me/{{ $socialWa }}" target="_blank" rel="noopener" aria-label="WhatsApp"><svg viewBox="0 0 24 24"><path d="M20 12a8 8 0 0 1-11.9 7L4 20l1.1-3.9A8 8 0 1 1 20 12Z"/><path d="M9 9.5c.5 3 2.5 5 5.5 5.5l1-1.5 2 1c-.5 1.5-2 2-3.5 1.5-3-1-5.5-3.5-6.5-6.5C8 8.5 8.5 7 10 6.5l1 2Z"/></svg></a>@endif
        </div>
      </div>
      <div class="foot-col reveal" style="--d:.1s">
        <h5>{{ App\Models\Setting::text('footer_shop_heading') }}</h5>
        @foreach(App\Models\Category::ordered()->take(4)->get() as $cat)
        <a href="{{ route('sarees', ['cat' => $cat->slug]) }}">{{ $cat->name }}</a>
        @endforeach
        @foreach(collect(preg_split('/\r?\n/', App\Models\Setting::text('footer_shop_extra')))->filter(fn ($l) => trim($l) !== '') as $line)
        @php($link = array_map('trim', explode('|', $line, 2)))
        <a href="{{ $link[1] ?? '#' }}">{{ $link[0] ?? '' }}</a>
        @endforeach
      </div>
      <div class="foot-col reveal" style="--d:.2s">
        <h5>{{ App\Models\Setting::text('footer_help_heading') }}</h5>
        @foreach(collect(preg_split('/\r?\n/', App\Models\Setting::text('footer_help_links')))->filter(fn ($l) => trim($l) !== '') as $line)
        @php($link = array_map('trim', explode('|', $line, 2)))
        <a href="{{ $link[1] ?? '#' }}">{{ $link[0] ?? '' }}</a>
        @endforeach
        <a href="{{ route('contact') }}">Contact Us</a>
      </div>
      <div class="foot-col news reveal" style="--d:.3s">
        <h5>{{ App\Models\Setting::text('footer_news_heading') }}</h5>
        <p>{{ App\Models\Setting::text('footer_news_text') }}</p>
        <form id="newsForm">
          <input type="email" placeholder="Your email address" aria-label="Email address" required>
          <button type="submit">{{ App\Models\Setting::text('footer_news_button') }}</button>
        </form>
      </div>
    </div>
    <div class="foot-bottom">
      <span>&copy; {{ date('Y') }} {{ App\Models\Setting::text('copyright_line') }}</span>
      <span class="pay"><span>UPI</span><span>Visa</span><span>Mastercard</span><span>COD</span></span>
    </div>
  </div>
</footer>
