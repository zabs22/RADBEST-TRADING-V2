@php($h = ($key ?? '') === 'home' ? '' : route('home'))
    <div class="drawer" id="drawer" aria-hidden="true">
      <div class="drawer-backdrop" data-drawer-close></div>
      <div class="drawer-panel" role="dialog" aria-modal="true" aria-label="Menu">
        <div class="drawer-head">
          <img src="{{ asset('images/logo/logo@2x.png') }}" width="192" height="40" alt="RAD Best Trading" loading="lazy" />
          <button class="drawer-close" type="button" data-drawer-close><svg class="i" aria-hidden="true"><use href="#i-close"/></svg><span class="visually-hidden">Close menu</span></button>
        </div>
        <div class="drawer-body">
          <nav aria-label="Mobile">
            <p class="eyebrow" style="margin-bottom:8px">Business lines</p>
            <ul class="drawer-nav">
              <li><a href="{{ route('office-furniture') }}"@if (($key ?? '') === 'office-furniture') aria-current="page"@endif>Office Furniture<small>01</small></a><ul class="drawer-sub"><li><a href="{{ route('office-furniture') }}#office">Office</a></li><li><a href="{{ route('office-furniture') }}#commercial">Commercial</a></li><li><a href="{{ route('office-furniture') }}#custom">Custom &amp; Made-to-Measure</a></li></ul></li>
              <li><a href="{{ route('fsl-lighting') }}"@if (($key ?? '') === 'fsl-lighting') aria-current="page"@endif>FSL Lighting<small>02</small></a></li>
              <li><a href="{{ route('window-blinds') }}"@if (($key ?? '') === 'window-blinds') aria-current="page"@endif>Window Blinds<small>03</small></a></li>
              <li><a href="{{ route('carpet-tiles') }}"@if (($key ?? '') === 'carpet-tiles') aria-current="page"@endif>Carpet Tiles<small>04</small></a></li>
              <li><a href="{{ route('silicone-sealant') }}"@if (($key ?? '') === 'silicone-sealant') aria-current="page"@endif>WACKER Sealant<small>05</small></a></li>
              <li><a href="{{ route('facade-systems') }}"@if (($key ?? '') === 'facade-systems') aria-current="page"@endif>Façade Systems<small>06</small></a></li>
            </ul>
            <p class="eyebrow" style="margin:32px 0 8px">Company</p>
            <ul class="drawer-nav">
              <li><a href="{{ $h }}#new-arrivals">New arrivals</a></li>
              <li><a href="{{ $h }}#solutions">Solutions by space</a></li>
              <li><a href="{{ $h }}#why">Why RAD Best</a></li>
              <li><a href="{{ $h }}#process">How we work</a></li>
              <li><a href="{{ $h }}#contact">Showroom &amp; contact</a></li>
              <li><a href="{{ route('request-quote') }}"@if (($key ?? '') === 'request-quote') aria-current="page"@endif>Contact us</a></li>
            </ul>
          </nav>
          <div class="channels" role="group" aria-label="Contact RAD Best">
  <a href="tel:{{ config('radbest.phone_tel') }}"><svg class="i" aria-hidden="true"><use href="#i-phone"/></svg><span>Call</span></a>
  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I%20have%20an%20enquiry." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg><span>WhatsApp</span></a>
  <a href="{{ config('radbest.telegram') }}" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-telegram"/></svg><span>Telegram</span></a>
  <a href="mailto:{{ config('radbest.email') }}?subject=Enquiry%20from%20the%20website"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg><span>Email</span></a>
</div>
          <div class="drawer-contact">
            <strong>Showroom</strong>
            <span>{{ config('radbest.address') }}</span>
            <a href="tel:{{ config('radbest.phone_tel') }}">{{ config('radbest.phone_display') }}</a>
            <a href="tel:{{ config('radbest.phone2_tel') }}">{{ config('radbest.phone2_display') }}</a>
            <a href="mailto:{{ config('radbest.email') }}">{{ config('radbest.email') }}</a>
          </div>
          <ul class="social">
  <li><a href="{{ config('radbest.facebook') }}" target="_blank" rel="noopener" aria-label="Facebook (opens in a new tab)"><svg class="i" aria-hidden="true"><use href="#i-facebook"/></svg></a></li>
  <li><a href="{{ config('radbest.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram (opens in a new tab)"><svg class="i" aria-hidden="true"><use href="#i-instagram"/></svg></a></li>
  <li><a href="{{ config('radbest.telegram') }}" target="_blank" rel="noopener" aria-label="Telegram (opens in a new tab)"><svg class="i" aria-hidden="true"><use href="#i-telegram"/></svg></a></li>
</ul>
        </div>
      </div>
    </div>
