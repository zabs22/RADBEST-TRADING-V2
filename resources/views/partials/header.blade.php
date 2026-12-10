@php($h = ($key ?? '') === 'home' ? '' : route('home'))
    <header class="site-header">
      <div class="wrap wrap--wide">
        <a class="brand" href="{{ ($key ?? '') === 'home' ? '#main' : route('home') }}"><img src="{{ asset('images/logo/logo@2x.png') }}" width="192" height="40" alt="RAD Best Trading home" /></a>
        <nav class="primary-nav" aria-label="Main">
          <ul>
            <li class="has-mega" data-open="false">
              <button class="nav-link" type="button" aria-expanded="false" aria-controls="mega">Business lines <svg class="i" aria-hidden="true"><use href="#i-chevron"/></svg></button>
              <div class="mega" id="mega">
                <div class="wrap wrap--wide mega-inner">
              <div class="mega-card">
                <a href="{{ route('office-furniture') }}"@if (($key ?? '') === 'office-furniture') aria-current="page"@endif>
                  <span class="frame zoom"><img src="{{ asset('images/web/resources-1-2-800.jpg') }}" width="1024" height="1536" alt="" loading="lazy" decoding="async" /></span>
                  <strong>Office Furniture <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></strong>
                </a>
                <small><a href="{{ route('office-furniture') }}#office">Office</a> · <a href="{{ route('office-furniture') }}#commercial">Commercial</a> · <a href="{{ route('office-furniture') }}#custom">Custom</a></small>
              </div>
              <div class="mega-card">
                <a href="{{ route('fsl-lighting') }}"@if (($key ?? '') === 'fsl-lighting') aria-current="page"@endif>
                  <span class="frame zoom"><img src="{{ asset('images/web/fsl-track-1-800.jpg') }}" width="800" height="800" alt="" loading="lazy" decoding="async" /></span>
                  <strong>FSL Lighting <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></strong>
                </a>
                <small>Exclusive importer of FSL light fittings.</small>
              </div>
              <div class="mega-card">
                <a href="{{ route('window-blinds') }}"@if (($key ?? '') === 'window-blinds') aria-current="page"@endif>
                  <span class="frame zoom"><img src="{{ asset('images/web/blinds-blackout-1-800.jpg') }}" width="800" height="1029" alt="" loading="lazy" decoding="async" /></span>
                  <strong>Window Blinds <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></strong>
                </a>
                <small>Roller, zebra and venetian blinds for light and privacy.</small>
              </div>
              <div class="mega-card">
                <a href="{{ route('carpet-tiles') }}"@if (($key ?? '') === 'carpet-tiles') aria-current="page"@endif>
                  <span class="frame zoom"><img src="{{ asset('images/web/carpet-2-800.jpg') }}" width="750" height="917" alt="" loading="lazy" decoding="async" /></span>
                  <strong>Carpet Tiles <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></strong>
                </a>
                <small>100% nylon modular tiles, 500 × 500 mm.</small>
              </div>
              <div class="mega-card">
                <a href="{{ route('silicone-sealant') }}"@if (($key ?? '') === 'silicone-sealant') aria-current="page"@endif>
                  <span class="frame zoom"><img src="{{ asset('images/web/sealant-2-800.jpg') }}" width="960" height="1280" alt="" loading="lazy" decoding="async" /></span>
                  <strong>WACKER Sealant <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></strong>
                </a>
                <small>Official exclusive WACKER® distributor in Ethiopia.</small>
              </div>
              <div class="mega-card">
                <a href="{{ route('facade-systems') }}"@if (($key ?? '') === 'facade-systems') aria-current="page"@endif>
                  <span class="frame zoom"><img src="{{ asset('images/web/facade-1.jpg') }}" width="960" height="720" alt="" loading="lazy" decoding="async" /></span>
                  <strong>Façade Systems <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></strong>
                </a>
                <small>Aluminium &amp; glass curtain walls, windows and doors.</small>
              </div>
                </div>
              </div>
            </li>
            <li><a class="nav-link" href="{{ $h }}#new-arrivals">New arrivals<span class="nav-dot" aria-hidden="true"></span></a></li>
            <li><a class="nav-link" href="{{ $h }}#solutions">Solutions by space</a></li>
            <li><a class="nav-link" href="{{ $h }}#why">Why RAD Best</a></li>
            <li><a class="nav-link" href="{{ $h }}#process">How we work</a></li>
            <li><a class="nav-link" href="{{ $h }}#contact">Showroom</a></li>
          </ul>
        </nav>
        <div class="header-actions">
          <a class="header-phone" href="tel:{{ config('radbest.phone_tel') }}"><svg class="i" aria-hidden="true"><use href="#i-phone"/></svg>{{ config('radbest.phone_display') }}</a>
          <a class="btn btn--primary btn--sm" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I%20have%20an%20enquiry." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg><span class="btn--wa-label">WhatsApp</span></a>
          <button class="search-button" type="button" data-search-open aria-haspopup="dialog" aria-label="Search the site"><svg class="i" aria-hidden="true"><use href="#i-search"/></svg></button>
          <button class="menu-button" type="button" data-drawer-open aria-controls="drawer" aria-expanded="false"><span></span><span class="visually-hidden">Open menu</span></button>
        </div>
      </div>
    </header>
