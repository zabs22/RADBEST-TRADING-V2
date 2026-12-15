@php($h = ($key ?? '') === 'home' ? '' : route('home'))
    <footer class="site-footer on-dark">
      <div class="wrap wrap--wide">
        <p class="footer-word" aria-hidden="true">RAD Best</p>
        <div class="footer-main">
          <div class="footer-brand">
            <div class="footer-brand-row">
              <img src="{{ asset('images/logo/footer-logo@2x.png') }}" width="172" height="34" alt="RAD Best Trading PLC" loading="lazy" />
              <ul class="social">
  <li><a href="{{ config('radbest.facebook') }}" target="_blank" rel="noopener" aria-label="Facebook (opens in a new tab)"><svg class="i" aria-hidden="true"><use href="#i-facebook"/></svg></a></li>
  <li><a href="{{ config('radbest.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram (opens in a new tab)"><svg class="i" aria-hidden="true"><use href="#i-instagram"/></svg></a></li>
  <li><a href="{{ config('radbest.telegram') }}" target="_blank" rel="noopener" aria-label="Telegram (opens in a new tab)"><svg class="i" aria-hidden="true"><use href="#i-telegram"/></svg></a></li>
</ul>
            </div>
            <p>B2B supplier of office furniture, FSL lighting, window blinds, carpet tiles, WACKER® sealants and aluminium &amp; glass façade systems to offices, commercial and institutional clients in Ethiopia.</p>
          </div>
          <details class="f-col" open>
            <summary><h2>Business Lines</h2><svg class="i" aria-hidden="true"><use href="#i-chevron"/></svg></summary>
            <ul><li><a href="{{ route('office-furniture') }}">Office Furniture</a></li><li><a href="{{ route('fsl-lighting') }}">FSL Lighting</a></li><li><a href="{{ route('window-blinds') }}">Window Blinds</a></li><li><a href="{{ route('carpet-tiles') }}">Carpet Tiles</a></li><li><a href="{{ route('silicone-sealant') }}">WACKER Sealant</a></li><li><a href="{{ route('facade-systems') }}">Façade Systems</a></li></ul>
          </details>
          <details class="f-col" open>
            <summary><h2>Company</h2><svg class="i" aria-hidden="true"><use href="#i-chevron"/></svg></summary>
            <ul>
              <li><a href="{{ $h }}#new-arrivals">New arrivals</a></li>
              <li><a href="{{ $h }}#solutions">Solutions by space</a></li>
              <li><a href="{{ $h }}#why">Why RAD Best</a></li>
              <li><a href="{{ $h }}#process">How we work</a></li>
              <li><a href="{{ $h }}#contact">Showroom &amp; contact</a></li>
              <li><a href="{{ route('request-quote') }}"@if (($key ?? '') === 'request-quote') aria-current="page"@endif>Contact us</a></li>
            </ul>
          </details>
          <details class="f-col" open>
            <summary><h2>Contact</h2><svg class="i" aria-hidden="true"><use href="#i-chevron"/></svg></summary>
            <ul class="footer-contact">
              <li><svg class="i" aria-hidden="true"><use href="#i-pin"/></svg><a href="{{ config('radbest.map_link') }}" target="_blank" rel="noopener">{{ config('radbest.address') }}</a></li>
              <li><svg class="i" aria-hidden="true"><use href="#i-phone"/></svg><a href="tel:{{ config('radbest.phone_tel') }}">{{ config('radbest.phone_display') }}</a></li>
              <li><svg class="i" aria-hidden="true"><use href="#i-phone"/></svg><a href="tel:{{ config('radbest.phone2_tel') }}">{{ config('radbest.phone2_display') }}</a></li>
              <li><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg><a href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I%20have%20an%20enquiry." target="_blank" rel="noopener">WhatsApp {{ config('radbest.phone_display') }}</a></li>
              <li><svg class="i" aria-hidden="true"><use href="#i-telegram"/></svg><a href="{{ config('radbest.telegram') }}" target="_blank" rel="noopener">Telegram @radbesttradingplc</a></li>
              <li><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg><a href="mailto:{{ config('radbest.email') }}">{{ config('radbest.email') }}</a></li>
            </ul>
          </details>
        </div>
        <div class="footer-bottom">
          <p>&copy; 2026 RAD Best Trading PLC. All rights reserved.</p>
          <p>Designed &amp; developed by <a href="https://drongotechnology.com" target="_blank" rel="noopener">Drongo Technology</a></p>
        </div>
      </div>
    </footer>
