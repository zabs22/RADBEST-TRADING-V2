@extends('layouts.app')

@section('content')
      <section class="p-hero">
        <div class="wrap wrap--wide p-hero-grid">
          <div class="p-hero-copy">
            <x-breadcrumb current="Window Blinds" />
            <p class="eyebrow reveal">Business line 03 / 06</p>
            <h1 class="display split">Window <em>Blinds</em></h1>
            <p class="lead reveal" style="--d:200ms">Roller, zebra and venetian blinds that control light and privacy while giving every window a clean, modern finish.</p>


          </div>
          <div class="p-stage" data-stage data-gallery data-rx="4" data-ry="-9">
            <div class="p-stage-scene" data-scene>
              <div class="p-stage-main" style="--ratio:4 / 5">
                <div class="frame"><img src="{{ asset('images/web/shatter-3.jpg') }}" srcset="{{ asset('images/web/shatter-3-800.jpg') }} 800w, {{ asset('images/web/shatter-3.jpg') }} 886w" sizes="(min-width: 1000px) 46vw, 92vw" width="886" height="1280" alt="Grey roller blind with chain control mounted below a window head" fetchpriority="high" decoding="async" /></div>
              </div>
              <div class="p-thumbs" role="group" aria-label="Window Blinds photos">
                <button type="button" aria-pressed="true" data-src="{{ asset('images/web/shatter-3.jpg') }}" data-srcset="{{ asset('images/web/shatter-3-800.jpg') }} 800w, {{ asset('images/web/shatter-3.jpg') }} 886w" data-alt="Grey roller blind with chain control mounted below a window head"><img src="{{ asset('images/web/shatter-3-800.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 1 of 3</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/shatter-2.jpg') }}" data-srcset="{{ asset('images/web/shatter-2-800.jpg') }} 800w, {{ asset('images/web/shatter-2.jpg') }} 1179w" data-alt="Zebra blinds in black, sand, grey and white" data-contain><img src="{{ asset('images/web/shatter-2-800.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 2 of 3</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/shatter-1.jpg') }}" data-srcset="{{ asset('images/web/shatter-1-800.jpg') }} 800w, {{ asset('images/web/shatter-1.jpg') }} 1200w" data-alt="Roller blinds in grey, sand, white and charcoal fabrics" data-contain><img src="{{ asset('images/web/shatter-1-800.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 3 of 3</span></button>
              </div>
              <div class="p-stage-tag"><small>See it in person</small><strong>Garad Mall Showroom</strong></div>
            </div>
          </div>
        </div>
      </section>

      <nav class="subnav" aria-label="On this page">
        <div class="wrap wrap--wide">
          <ul><li><a href="#range">The range</a></li><li><a href="#applications">Where it's used</a></li><li><a href="#docs">Catalogues</a></li><li><a href="#process">How we work</a></li><li><a href="#more">Other lines</a></li></ul>
        </div>
      </nav>

      <section class="section">
        <div class="wrap">
          <div class="range-group" id="range">

            <div class="range-head">
              <div>
                <p class="eyebrow reveal">The range</p>
                <h2 class="h2 split" style="margin-top:12px">Window Blinds We Supply</h2>
              </div>
              <p class="lead reveal">Every item can be quoted on its own or as part of a complete fit-out. Select an item to enquire about it directly.</p>
            </div>
            <ul class="items">
              <li class="item reveal" data-tilt="4" style="--d:0ms">
                <div class="item-top"><small>01</small><h3>Roller Blinds</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Roller%20Blinds%20(Window%20Blinds).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Roller Blinds on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Roller%20Blinds%20(Window%20Blinds)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Roller%20Blinds%20(Window%20Blinds).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Roller Blinds"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:70ms">
                <div class="item-top"><small>02</small><h3>Zebra Blinds</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Zebra%20Blinds%20(Window%20Blinds).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Zebra Blinds on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Zebra%20Blinds%20(Window%20Blinds)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Zebra%20Blinds%20(Window%20Blinds).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Zebra Blinds"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:140ms">
                <div class="item-top"><small>03</small><h3>Venetian Blinds</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Venetian%20Blinds%20(Window%20Blinds).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Venetian Blinds on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Venetian%20Blinds%20(Window%20Blinds)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Venetian%20Blinds%20(Window%20Blinds).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Venetian Blinds"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:0ms">
                <div class="item-top"><small>04</small><h3>Vertical Blinds</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Vertical%20Blinds%20(Window%20Blinds).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Vertical Blinds on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Vertical%20Blinds%20(Window%20Blinds)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Vertical%20Blinds%20(Window%20Blinds).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Vertical Blinds"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:70ms">
                <div class="item-top"><small>05</small><h3>Roman Blinds</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Roman%20Blinds%20(Window%20Blinds).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Roman Blinds on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Roman%20Blinds%20(Window%20Blinds)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Roman%20Blinds%20(Window%20Blinds).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Roman Blinds"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:140ms">
                <div class="item-top"><small>06</small><h3>Blackout Blinds</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Blackout%20Blinds%20(Window%20Blinds).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Blackout Blinds on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Blackout%20Blinds%20(Window%20Blinds)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Blackout%20Blinds%20(Window%20Blinds).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Blackout Blinds"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </section>

      <section id="applications" class="section bg-paper">
        <div class="wrap">
          <div class="apps">
            <div style="display:grid;gap:var(--space-5)">
              <p class="eyebrow reveal">Where it's used</p>
              <h2 class="h2 split">Specified for <em>Business</em> Spaces</h2>
              <ul class="apps-list reveal">
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Offices</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Meeting rooms</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Hotels</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Schools</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Banks</li>
              </ul>
            </div>
            <div class="docs-card reveal" id="docs">
              <svg class="i i--lg" aria-hidden="true"><use href="#i-file"/></svg>
              <h3 class="h3">Catalogues &amp; Datasheets</h3>
              <p class="muted">Ask for the current catalogue, specifications and datasheets for any item in the window blinds range. We will send them on WhatsApp or by email.</p>
              <div class="form-actions">
                <a class="btn btn--primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20please%20send%20me%20the%20window%20blinds%20catalogue%20and%20datasheets." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg> Request on WhatsApp</a>
                <a class="btn btn--outline" href="mailto:{{ config('radbest.email') }}?subject=Catalogue%20request%3A%20Window%20Blinds&body=Hello%20RAD%20Best%2C%0A%0APlease%20send%20me%20the%20current%20window%20blinds%20catalogue%20and%20datasheets.%0A%0AThank%20you."><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg> By email</a>
              </div>
            </div>
          </div>
        </div>
      </section>

@include('partials.process')

      <section id="more" class="section">
        <div class="wrap wrap--wide">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">Complete the space</p>
              <h2 class="h2 split">Our Other <em>Business Lines</em></h2>
            </div>
            <p class="lead reveal">One quotation can cover every line in your project.</p>
          </div>
          <ul class="others">
            <li class="reveal" style="--d:0ms"><a class="line-tile" href="{{ route('office-furniture') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/resources-1-2.jpg') }}" srcset="{{ asset('images/web/resources-1-2-800.jpg') }} 800w, {{ asset('images/web/resources-1-2.jpg') }} 1024w" sizes="(min-width: 900px) 19vw, 50vw" width="1024" height="1536" alt="Executive leather office chair at a desk with lit shelving behind" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">01 / 06</span>
            <span class="tile-name">Office Furniture</span>
            <span class="tile-desc">Executive, workstation, boardroom, commercial and made-to-measure furniture.</span>
            <span class="tile-cta">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </a></li>
            <li class="reveal" style="--d:70ms"><a class="line-tile" href="{{ route('fsl-lighting') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/fsl-track-1.jpg') }}" srcset="{{ asset('images/web/fsl-track-1-800.jpg') }} 800w, {{ asset('images/web/fsl-track-1.jpg') }} 1280w" sizes="(min-width: 900px) 31vw, 50vw" width="1280" height="1280" alt="Black adjustable LED track spotlights on a ceiling rail" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">02 / 06</span>
            <span class="tile-name">FSL Lighting</span>
            <span class="tile-desc">Exclusive FSL importer: indoor, commercial, outdoor and smart lighting.</span>
            <span class="tile-cta">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </a></li>
            <li class="reveal" style="--d:140ms"><a class="line-tile" href="{{ route('carpet-tiles') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/carpet-2.jpg') }}" width="750" height="917" alt="Stacked nylon carpet tiles in charcoal, navy, aqua, sand and grey" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">04 / 06</span>
            <span class="tile-name">Carpet Tiles</span>
            <span class="tile-desc">100% nylon 500 × 500 mm tiles in nine colourways.</span>
            <span class="tile-cta">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </a></li>
            <li class="reveal" style="--d:210ms"><a class="line-tile" href="{{ route('silicone-sealant') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/sealant-2.jpg') }}" srcset="{{ asset('images/web/sealant-2-800.jpg') }} 800w, {{ asset('images/web/sealant-2.jpg') }} 960w" sizes="(min-width: 900px) 19vw, 50vw" width="960" height="1280" alt="Cartridge of WACKER GP general-purpose silicone sealant" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">05 / 06</span>
            <span class="tile-name">WACKER Sealant</span>
            <span class="tile-desc">Official WACKER® distributor: GP, GS, WN, hybrid and façade grades.</span>
            <span class="tile-cta">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </a></li>
            <li class="reveal" style="--d:280ms"><a class="line-tile" href="{{ route('facade-systems') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/facade-1.jpg') }}" width="960" height="720" alt="Glass curtain-wall tower seen from below" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">06 / 06</span>
            <span class="tile-name">Façade Systems</span>
            <span class="tile-desc">Aluminium & glass: curtain walls, windows, doors and shopfronts.</span>
            <span class="tile-cta">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </a></li>
          </ul>
        </div>
      </section>

      <x-cta-band line="Window Blinds" wa-text="Hello RAD Best, I'd like a quote for window blinds." subject="Enquiry: Window Blinds">Planning a Fit-Out? <em>Let's Talk.</em></x-cta-band>
@endsection
