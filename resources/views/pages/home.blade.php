@extends('layouts.app')

@section('content')
      <section class="hero hero--show on-dark" data-hx aria-label="Our business lines" style="--hx-ms:6500ms">
        <!-- Ambient glow: a blurred copy of the active product photo tints the whole hero -->
        <div class="hx-ambient" aria-hidden="true"><div class="hx-ambient-in">
          <img class="is-active" src="{{ asset('images/web/section-benefit-800.jpg') }}" alt="" decoding="async" />
          <img src="{{ asset('images/web/spot-5.jpg') }}" alt="" decoding="async" />
          <img src="{{ asset('images/web/blinds-blackout-1-800.jpg') }}" alt="" decoding="async" />
          <img src="{{ asset('images/web/carpet-office-1.jpg') }}" alt="" decoding="async" />
          <img src="{{ asset('images/web/wk-bead.jpg') }}" alt="" decoding="async" />
          <img src="{{ asset('images/web/facade-1.jpg') }}" alt="" decoding="async" />
        </div></div>

        <div class="wrap wrap--wide hx-inner">
          <!-- Left: copy -->
          <div class="hx-copy">
            <div class="hx-texts">
              <div class="hx-text is-active">
                <p class="hx-label"><span>01</span>Office Furniture</p>
                <h1 class="display">Complete Office Furniture Solutions for <em>Businesses.</em></h1>
                <p class="lead">From Executive Offices and Workstations to Meeting Rooms, Boardrooms and Collaborative Spaces, we provide comprehensive office furniture solutions to create functional, comfortable and professionally designed workplaces.</p>
                <a class="hx-link" href="{{ route('office-furniture') }}">Explore Office Furniture <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
              </div>
              <div class="hx-text">
                <p class="hx-label"><span>02</span>FSL Lighting</p>
                <h2 class="display">Light Fittings from <em>FSL.</em></h2>
                <p class="lead">Exclusive Importer and Distributor of FSL: LED bulbs, Downlights, Linear Lights, Floodlights and Smart Lighting.</p>
                <a class="hx-link" href="{{ route('fsl-lighting') }}">Explore FSL Lighting <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
              </div>
              <div class="hx-text">
                <p class="hx-label"><span>03</span>Window Blinds</p>
                <h2 class="display">Functional Window Blinds. Designed for <em>Modern Spaces.</em></h2>
                <p class="lead">Discover a versatile range of Roller, Zebra and Venetian blinds that combine light control, privacy and style. Ideal for offices, banks, hotels and other commercial environments.</p>
                <a class="hx-link" href="{{ route('window-blinds') }}">Explore Window Blinds <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
              </div>
              <div class="hx-text">
                <p class="hx-label"><span>04</span>Carpet Tiles</p>
                <h2 class="display">Floors That Look New <em>for Years.</em></h2>
                <p class="lead">100% nylon 500 × 500 mm tiles with waterproof PVC backing, in nine colourways. Replace one tile, not the whole floor.</p>
                <a class="hx-link" href="{{ route('carpet-tiles') }}">Explore Carpet Tiles <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
              </div>
              <div class="hx-text">
                <p class="hx-label"><span>05</span>WACKER® Sealant</p>
                <h2 class="display">Weatherproof Joints for Every <em>Structure.</em></h2>
                <p class="lead">Official Exclusive Distributor of WACKER in Ethiopia: General Purpose, Sanitary, Weatherseal, Façade, Structural Glazing and Specialty Sealants.</p>
                <a class="hx-link" href="{{ route('silicone-sealant') }}">Explore WACKER Sealants <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
              </div>
              <div class="hx-text">
                <p class="hx-label"><span>06</span>Façade Systems</p>
                <h2 class="display">Complete Aluminum &amp; Glass Solutions for <em>Modern Buildings.</em></h2>
                <p class="lead">From Architectural Curtain Walls and aluminum windows to doors, shopfronts and glass partitions, we deliver quality aluminum and glass solutions that combine aesthetics, functionality and durability for commercial buildings.</p>
                <a class="hx-link" href="{{ route('facade-systems') }}">Explore Façade Systems <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
              </div>
            </div>

            <p class="hero-note reveal" style="--d:300ms"><span><svg class="i" aria-hidden="true"><use href="#i-pin"/></svg>Showroom: {{ config('radbest.address') }}</span></p>
          </div>

          <!-- Right: layered product stage, one per slide -->
          <div class="hx-stages" aria-hidden="true">
            <div class="hx-stage is-active">
              <span class="hx-num">01</span>
              <figure class="hx-main"><img src="{{ asset('images/web/section-benefit.jpg') }}" srcset="{{ asset('images/web/section-benefit-800.jpg') }} 800w, {{ asset('images/web/section-benefit.jpg') }} 1081w" sizes="(min-width: 1000px) 32vw, 70vw" width="1081" height="1396" alt="Modern office fitted out with executive desks and chairs" fetchpriority="high" decoding="async" /></figure>
              <figure class="hx-sub"><img src="{{ asset('images/web/resources-1-4-800.jpg') }}" width="800" height="1000" alt="Meeting room with high-back leather chairs" decoding="async" /></figure>
              <span class="hx-tag"><svg class="i" aria-hidden="true"><use href="#i-layers"/></svg>Executive · Workstation · Boardroom</span>
            </div>
            <div class="hx-stage">
              <span class="hx-num">02</span>
              <figure class="hx-main"><img src="{{ asset('images/web/flood-1.jpg') }}" width="900" height="900" alt="FSL 10W IP66 LED floodlight" decoding="async" /></figure>
              <figure class="hx-sub"><img src="{{ asset('images/web/linear-3.jpg') }}" width="900" height="900" alt="Suspended black linear LED light" decoding="async" /></figure>
              <span class="hx-tag"><svg class="i" aria-hidden="true"><use href="#i-layers"/></svg>Exclusive FSL Importer</span>
            </div>
            <div class="hx-stage">
              <span class="hx-num">03</span>
              <figure class="hx-main"><img src="{{ asset('images/web/blinds-blackout-1.jpg') }}" srcset="{{ asset('images/web/blinds-blackout-1-800.jpg') }} 800w, {{ asset('images/web/blinds-blackout-1.jpg') }} 995w" sizes="(min-width: 1000px) 32vw, 70vw" width="995" height="1280" alt="Grey blackout window blind in a bedroom" decoding="async" /></figure>
              <figure class="hx-sub"><img src="{{ asset('images/web/blinds-zebra-3-800.jpg') }}" width="800" height="1057" alt="Zebra window blinds in a meeting room" decoding="async" /></figure>
              <span class="hx-tag"><svg class="i" aria-hidden="true"><use href="#i-layers"/></svg>Roller · Zebra · Blackout</span>
            </div>
            <div class="hx-stage">
              <span class="hx-num">04</span>
              <figure class="hx-main"><img src="{{ asset('images/web/carpet-office-1.jpg') }}" width="727" height="830" alt="Nylon carpet tiles laid in an open-plan office" decoding="async" /></figure>
              <figure class="hx-sub"><img src="{{ asset('images/web/carpet-office-2.jpg') }}" width="496" height="643" alt="Carpet tile colourways laid in a pattern" decoding="async" /></figure>
              <span class="hx-tag"><svg class="i" aria-hidden="true"><use href="#i-layers"/></svg>100% Nylon · 500 × 500 mm</span>
            </div>
            <div class="hx-stage">
              <span class="hx-num">05</span>
              <figure class="hx-main"><img src="{{ asset('images/web/wk-lineup.jpg') }}" srcset="{{ asset('images/web/wk-lineup-800.jpg') }} 800w, {{ asset('images/web/wk-lineup.jpg') }} 1000w" sizes="(min-width: 1000px) 32vw, 70vw" width="1000" height="1290" alt="WACKER silicone sealant cartridges" decoding="async" /></figure>
              <figure class="hx-sub"><img src="{{ asset('images/web/wk-lineup-2.jpg') }}" width="1000" height="1290" alt="WACKER sealant cartridges for glazing and façades" decoding="async" /></figure>
              <span class="hx-tag"><svg class="i" aria-hidden="true"><use href="#i-layers"/></svg>Official WACKER® Distributor</span>
            </div>
            <div class="hx-stage">
              <span class="hx-num">06</span>
              <figure class="hx-main"><img src="{{ asset('images/web/facade-1.jpg') }}" width="960" height="720" alt="Aluminium and glass façade on a commercial building" decoding="async" /></figure>
              <figure class="hx-sub"><img src="{{ asset('images/web/facade-3.jpg') }}" width="960" height="720" alt="Glass curtain wall detail" decoding="async" /></figure>
              <span class="hx-tag"><svg class="i" aria-hidden="true"><use href="#i-layers"/></svg>Curtain Walls · Windows · Doors</span>
            </div>
          </div>
        </div>

        <!-- Thumbnail navigation with per-slide progress -->
        <div class="wrap wrap--wide hx-nav">
          <div class="hx-nav-inner" role="group" aria-label="Choose a business line">
            <div class="hx-tabs">
              <button class="hx-tab" type="button" aria-current="true"><img src="{{ asset('images/web/section-benefit-800.jpg') }}" alt="" decoding="async" /><span class="hx-tab-txt"><small>01</small><span>Office Furniture</span></span><span class="hx-tab-bar" aria-hidden="true"><i></i></span></button>
              <button class="hx-tab" type="button" aria-current="false"><img src="{{ asset('images/web/track-2.jpg') }}" alt="" decoding="async" /><span class="hx-tab-txt"><small>02</small><span>FSL Lighting</span></span><span class="hx-tab-bar" aria-hidden="true"><i></i></span></button>
              <button class="hx-tab" type="button" aria-current="false"><img src="{{ asset('images/web/blinds-blackout-1-800.jpg') }}" alt="" decoding="async" /><span class="hx-tab-txt"><small>03</small><span>Window Blinds</span></span><span class="hx-tab-bar" aria-hidden="true"><i></i></span></button>
              <button class="hx-tab" type="button" aria-current="false"><img src="{{ asset('images/web/carpet-office-1.jpg') }}" alt="" decoding="async" /><span class="hx-tab-txt"><small>04</small><span>Carpet Tiles</span></span><span class="hx-tab-bar" aria-hidden="true"><i></i></span></button>
              <button class="hx-tab" type="button" aria-current="false"><img src="{{ asset('images/web/wk-lineup-800.jpg') }}" alt="" decoding="async" /><span class="hx-tab-txt"><small>05</small><span>WACKER Sealant</span></span><span class="hx-tab-bar" aria-hidden="true"><i></i></span></button>
              <button class="hx-tab" type="button" aria-current="false"><img src="{{ asset('images/web/facade-1.jpg') }}" alt="" decoding="async" /><span class="hx-tab-txt"><small>06</small><span>Façade Systems</span></span><span class="hx-tab-bar" aria-hidden="true"><i></i></span></button>
            </div>
            <div class="hx-arrows">
              <button class="hx-arrow" type="button" data-hx-prev aria-label="Previous business line"><svg class="i" aria-hidden="true"><use href="#i-arrow-left"/></svg></button>
              <button class="hx-arrow" type="button" data-hx-next aria-label="Next business line"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></button>
            </div>
          </div>
        </div>
      </section>

      <!-- NEW ARRIVALS: to feature a new product, copy one <li class="na-card"> and change the photo, line, name, note and WhatsApp text. Keep 4 cards (or 8). -->
      <section id="new-arrivals" class="section na-section" aria-labelledby="na-title">
        <div class="wrap wrap--wide">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal"><span class="na-pulse" aria-hidden="true"></span>Just landed</p>
              <h2 class="h2 split" id="na-title">New <em>Arrivals</em></h2>
            </div>
            <p class="lead reveal">We import new contemporary designs throughout the year. These are the latest pieces in our Garad Mall showroom. Stock of each design is limited, so enquire early.</p>
          </div>
          <ul class="na-grid">
            <li class="na-card reveal" style="--d:0ms">
              <a class="na-media" href="{{ route('office-furniture') }}#office" tabindex="-1" aria-hidden="true"><img src="{{ asset('images/web/office-3.jpg') }}" srcset="{{ asset('images/web/office-3-800.jpg') }} 800w, {{ asset('images/web/office-3.jpg') }} 1600w" sizes="(min-width: 1100px) 24vw, (min-width: 640px) 46vw, 92vw" width="1600" height="903" alt="" loading="lazy" decoding="async" /><span class="na-badge">New</span></a>
              <div class="na-body">
                <small>Office Furniture</small>
                <h3><a href="{{ route('office-furniture') }}#office">Executive Desk with Side Return</a></h3>
                <p>Two-tone executive desk with a matching side return for storage and a second work surface.</p>
                <a class="na-enquire" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'm%20interested%20in%20the%20new%20arrival%3A%20Executive%20Desk%20with%20Side%20Return." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
              </div>
            </li>
            <li class="na-card reveal" style="--d:70ms">
              <a class="na-media" href="{{ route('office-furniture') }}#office" tabindex="-1" aria-hidden="true"><img src="{{ asset('images/web/service-item-3.jpg') }}" srcset="{{ asset('images/web/service-item-3-800.jpg') }} 800w, {{ asset('images/web/service-item-3.jpg') }} 1600w" sizes="(min-width: 1100px) 24vw, (min-width: 640px) 46vw, 92vw" width="1600" height="920" alt="" loading="lazy" decoding="async" /><span class="na-badge">New</span></a>
              <div class="na-body">
                <small>Office Furniture</small>
                <h3><a href="{{ route('office-furniture') }}#office">High-Back Meeting Chairs</a></h3>
                <p>Black Leather high-back chairs on chrome bases for Boardrooms and Meeting Rooms.</p>
                <a class="na-enquire" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'm%20interested%20in%20the%20new%20arrival%3A%20High-Back%20Meeting%20Chairs." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
              </div>
            </li>
            <li class="na-card reveal" style="--d:140ms">
              <a class="na-media na-media--contain" href="{{ route('fsl-lighting') }}#type-magnetic" tabindex="-1" aria-hidden="true"><img src="{{ asset('images/web/magnetic-4.jpg') }}" sizes="(min-width: 1100px) 24vw, (min-width: 640px) 46vw, 92vw" width="900" height="900" alt="" loading="lazy" decoding="async" /><span class="na-badge">New</span></a>
              <div class="na-body">
                <small>FSL Lighting</small>
                <h3><a href="{{ route('fsl-lighting') }}#type-magnetic">FSL Magnetic Track Lighting</a></h3>
                <p>Slim magnetic-rail lights with snap-on spots and linear heads. Sleek, modern and easy to rearrange.</p>
                <a class="na-enquire" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'm%20interested%20in%20the%20new%20arrival%3A%20FSL%20Magnetic%20Track%20Lighting." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
              </div>
            </li>
            <li class="na-card reveal" style="--d:210ms">
              <a class="na-media" href="{{ route('window-blinds') }}#range" tabindex="-1" aria-hidden="true"><img src="{{ asset('images/web/blinds-zebra-2.jpg') }}" sizes="(min-width: 1100px) 24vw, (min-width: 640px) 46vw, 92vw" width="709" height="1280" alt="" loading="lazy" decoding="async" /><span class="na-badge">New</span></a>
              <div class="na-body">
                <small>Window Blinds</small>
                <h3><a href="{{ route('window-blinds') }}#range">Zebra Blinds</a></h3>
                <p>Day-and-Night Zebra Blinds in grey, beige, white and black fabrics.</p>
                <a class="na-enquire" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'm%20interested%20in%20the%20new%20arrival%3A%20Zebra%20Blinds." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
              </div>
            </li>
          </ul>
          <div class="na-foot reveal">
            <span><svg class="i" aria-hidden="true"><use href="#i-sparkle"/></svg>Be the first to see new stock: we post every new arrival on our channels.</span>
            <span class="na-follow">
              <a class="na-tg" href="{{ config('radbest.telegram') }}" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-telegram"/></svg>Follow on Telegram</a>
              <a href="{{ config('radbest.instagram') }}" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-instagram"/></svg>Instagram</a>
            </span>
          </div>
        </div>
      </section>

      <section class="lines" aria-labelledby="lines-title">
        <div class="wrap wrap--wide">
          <h2 class="visually-hidden" id="lines-title">Our Six Business Lines</h2>
          <ul class="lines-grid">
            <li class="reveal" style="--d:0ms"><a class="line-tile" href="{{ route('office-furniture') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/resources-1-2.jpg') }}" srcset="{{ asset('images/web/resources-1-2-800.jpg') }} 800w, {{ asset('images/web/resources-1-2.jpg') }} 1024w" sizes="(min-width: 1100px) 31vw, (min-width: 700px) 46vw, 50vw" width="1024" height="1536" alt="Executive leather office chair at a desk with lit shelving behind" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">01 / 06</span>
            <span class="tile-name">Office Furniture</span>
            <span class="tile-desc">Executive, Workstation, Boardroom, Commercial and Made-to-Measure Furniture.</span>
            <span class="tile-cta">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </a></li>
            <li class="reveal" style="--d:70ms"><a class="line-tile" href="{{ route('fsl-lighting') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/spot-1.jpg') }}" width="900" height="900" alt="Recessed white LED spotlight with adjustable gimbal" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">02 / 06</span>
            <span class="tile-name">FSL Lighting</span>
            <span class="tile-desc">Exclusive FSL Importer: Indoor, Commercial, outdoor and smart lighting.</span>
            <span class="tile-cta">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </a></li>
            <li class="reveal" style="--d:140ms"><a class="line-tile" href="{{ route('window-blinds') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/blinds-roller-2.jpg') }}" srcset="{{ asset('images/web/blinds-roller-2-800.jpg') }} 800w, {{ asset('images/web/blinds-roller-2.jpg') }} 1280w" sizes="(min-width: 1100px) 31vw, (min-width: 700px) 46vw, 50vw" width="1280" height="853" alt="Patterned roller blinds fitted across patio doors" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">03 / 06</span>
            <span class="tile-name">Window Blinds</span>
            <span class="tile-desc">Roller, Zebra and Blackout Blinds for light and privacy.</span>
            <span class="tile-cta">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </a></li>
            <li class="reveal" style="--d:0ms"><a class="line-tile" href="{{ route('carpet-tiles') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/carpet-2.jpg') }}" width="750" height="917" alt="Stacked nylon carpet tiles in charcoal, navy, aqua, sand and grey" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">04 / 06</span>
            <span class="tile-name">Carpet Tiles</span>
            <span class="tile-desc">100% nylon 500 × 500 mm tiles in nine colourways.</span>
            <span class="tile-cta">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </a></li>
            <li class="reveal" style="--d:70ms"><a class="line-tile" href="{{ route('silicone-sealant') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/wk-lineup.jpg') }}" sizes="(min-width: 1100px) 31vw, (min-width: 700px) 46vw, 50vw" width="1000" height="1290" alt="WACKER silicone sealant cartridges" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">05 / 06</span>
            <span class="tile-name">WACKER Sealant</span>
            <span class="tile-desc">Official WACKER® Distributor: GP, GP+, WN, Façade and Structural Glazing Grades.</span>
            <span class="tile-cta">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </a></li>
            <li class="reveal" style="--d:140ms"><a class="line-tile" href="{{ route('facade-systems') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/facade-1.jpg') }}" width="960" height="720" alt="Glass curtain-wall tower seen from below" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">06 / 06</span>
            <span class="tile-name">Façade Systems</span>
            <span class="tile-desc">Aluminium & Glass: Curtain Walls, Windows, Doors and Shopfronts.</span>
            <span class="tile-cta">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </a></li>
          </ul>
          <div class="brands">
            <a class="brand-card brand-card--fsl reveal" href="{{ route('fsl-lighting') }}">
              <span class="brand-card-mark" aria-hidden="true">FSL</span>
              <span class="brand-card-txt"><small>Exclusive Importer &amp; Distributor</small><strong>FSL Lighting</strong><span>Foshan Electrical and Lighting, making lights since 1958 and exporting to 120+ countries.</span></span>
              <img src="{{ asset('images/web/fsl-type-flood.jpg') }}" width="600" height="600" alt="" loading="lazy" decoding="async" />
              <span class="brand-card-cta" aria-hidden="true"><svg class="i"><use href="#i-arrow"/></svg></span>
            </a>
            <a class="brand-card brand-card--wacker reveal" style="--d:90ms" href="{{ route('silicone-sealant') }}">
              <span class="brand-card-mark" aria-hidden="true">WACKER</span>
              <span class="brand-card-txt"><small>Official Exclusive Distributor in Ethiopia</small><strong>WACKER® Sealants</strong><span>Silicone Sealants for construction, glazing, sanitary, food-contact and specialty use.</span></span>
              <img src="{{ asset('images/web/wk-lineup-2-800.jpg') }}" width="800" height="1031" alt="" loading="lazy" decoding="async" />
              <span class="brand-card-cta" aria-hidden="true"><svg class="i"><use href="#i-arrow"/></svg></span>
            </a>
          </div>
          <div class="lines-foot reveal">
            <span>Six Business Lines for Offices, Commercial and Institutional Clients.</span>
            <a class="link-arrow" href="#solutions">See them together in a space <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
          </div>
        </div>
      </section>

      <section class="section bg-ink on-dark cf-section" aria-labelledby="gallery-title">
        <div class="wrap">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">Inside the range</p>
              <h2 class="h2 split" id="gallery-title">A Closer Look at <em>What We Supply</em></h2>
            </div>
            <p class="lead reveal"></p>
          </div>
        </div>
        <div class="wrap wrap--wide">
          <div class="cf reveal" data-cf tabindex="0" role="region" aria-roledescription="carousel" aria-label="Product gallery. Use the left and right arrow keys to browse">
            <div class="cf-track">
              <figure class="cf-item" aria-roledescription="slide" aria-label="1 of 10"><img src="{{ asset('images/web/custom-1.jpg') }}" srcset="{{ asset('images/web/custom-1-800.jpg') }} 800w, {{ asset('images/web/custom-1.jpg') }} 1600w" sizes="(min-width: 700px) 34vw, 70vw" width="1600" height="900" alt="Executive office suite with a walnut desk, leather chair and city views" loading="lazy" decoding="async" /><figcaption><small>Office Furniture</small><strong>Executive Office Suite</strong><a class="link-arrow" href="{{ route('office-furniture') }}">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></figcaption></figure>
              <figure class="cf-item" aria-roledescription="slide" aria-label="2 of 10"><img src="{{ asset('images/web/panel-3.jpg') }}" width="900" height="900" alt="Square surface-mounted LED panel light" loading="lazy" decoding="async" /><figcaption><small>FSL Lighting</small><strong>FSL LED Panel Lights</strong><a class="link-arrow" href="{{ route('fsl-lighting') }}">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></figcaption></figure>
              <figure class="cf-item" aria-roledescription="slide" aria-label="3 of 10"><img src="{{ asset('images/web/carpet-office-3.jpg') }}" width="636" height="680" alt="Reception area laid with sand-coloured carpet tiles" loading="lazy" decoding="async" /><figcaption><small>Carpet Tiles</small><strong>Carpet Tiles in Reception</strong><a class="link-arrow" href="{{ route('carpet-tiles') }}">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></figcaption></figure>
              <figure class="cf-item" aria-roledescription="slide" aria-label="4 of 10"><img src="{{ asset('images/web/service-item-1.jpg') }}" srcset="{{ asset('images/web/service-item-1-800.jpg') }} 800w, {{ asset('images/web/service-item-1.jpg') }} 1600w" sizes="(min-width: 700px) 34vw, 70vw" width="1600" height="907" alt="Boardroom table with black leather executive chairs" loading="lazy" decoding="async" /><figcaption><small>Office Furniture</small><strong>Boardroom Table</strong><a class="link-arrow" href="{{ route('office-furniture') }}">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></figcaption></figure>
              <figure class="cf-item" aria-roledescription="slide" aria-label="5 of 10"><img src="{{ asset('images/web/facade-2.jpg') }}" width="960" height="720" alt="Curved glass curtain wall against a blue sky" loading="lazy" decoding="async" /><figcaption><small>Façade Systems</small><strong>Curtain Wall Glazing</strong><a class="link-arrow" href="{{ route('facade-systems') }}">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></figcaption></figure>
              <figure class="cf-item" aria-roledescription="slide" aria-label="6 of 10"><img src="{{ asset('images/web/commercial-2.jpg') }}" srcset="{{ asset('images/web/commercial-2-800.jpg') }} 800w, {{ asset('images/web/commercial-2.jpg') }} 1600w" sizes="(min-width: 700px) 34vw, 70vw" width="1600" height="900" alt="Black leather sofas and armchair around a timber coffee table" loading="lazy" decoding="async" /><figcaption><small>Office Furniture</small><strong>Waiting Area Seating</strong><a class="link-arrow" href="{{ route('office-furniture') }}">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></figcaption></figure>
              <figure class="cf-item" aria-roledescription="slide" aria-label="7 of 10"><img src="{{ asset('images/web/blinds-roller-1.jpg') }}" srcset="{{ asset('images/web/blinds-roller-1-800.jpg') }} 800w, {{ asset('images/web/blinds-roller-1.jpg') }} 1280w" sizes="(min-width: 700px) 34vw, 70vw" width="1280" height="792" alt="Light-filtering roller blinds in an open-plan kitchen with timber beams" loading="lazy" decoding="async" /><figcaption><small>Window Blinds</small><strong>Roller Blinds</strong><a class="link-arrow" href="{{ route('window-blinds') }}">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></figcaption></figure>
              <figure class="cf-item" aria-roledescription="slide" aria-label="8 of 10"><img src="{{ asset('images/web/blinds-zebra-1.jpg') }}" srcset="{{ asset('images/web/blinds-zebra-1-800.jpg') }} 800w, {{ asset('images/web/blinds-zebra-1.jpg') }} 1280w" sizes="(min-width: 700px) 34vw, 70vw" width="1280" height="853" alt="Grey zebra blind on a floor-to-ceiling window in a meeting room" loading="lazy" decoding="async" /><figcaption><small>Window Blinds</small><strong>Zebra Blinds</strong><a class="link-arrow" href="{{ route('window-blinds') }}">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></figcaption></figure>
              <figure class="cf-item" aria-roledescription="slide" aria-label="9 of 10"><img src="{{ asset('images/web/blinds-blackout-2.jpg') }}" srcset="{{ asset('images/web/blinds-blackout-2-800.jpg') }} 800w, {{ asset('images/web/blinds-blackout-2.jpg') }} 1280w" sizes="(min-width: 700px) 34vw, 70vw" width="1280" height="792" alt="White opaque roller blind in a bathroom" loading="lazy" decoding="async" /><figcaption><small>Window Blinds</small><strong>Blackout Blinds</strong><a class="link-arrow" href="{{ route('window-blinds') }}">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></figcaption></figure>
              <figure class="cf-item" aria-roledescription="slide" aria-label="10 of 10"><img src="{{ asset('images/web/carpet-office-4.jpg') }}" width="631" height="766" alt="Office breakout area laid with grey patterned carpet tiles" loading="lazy" decoding="async" /><figcaption><small>Carpet Tiles</small><strong>Carpet Tiles in a Breakout Area</strong><a class="link-arrow" href="{{ route('carpet-tiles') }}">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></figcaption></figure>
            </div>
          </div>
          <div class="cf-controls">
            <button class="cf-btn" type="button" data-cf-prev><svg class="i" aria-hidden="true"><use href="#i-arrow-left"/></svg><span class="visually-hidden">Previous photo</span></button>
            <div class="cf-dots"><button type="button" aria-pressed="false"><span class="visually-hidden">Show photo 1: Executive office suite</span></button><button type="button" aria-pressed="false"><span class="visually-hidden">Show photo 2: FSL LED bulbs</span></button><button type="button" aria-pressed="false"><span class="visually-hidden">Show photo 3: Carpet tiles in reception</span></button><button type="button" aria-pressed="false"><span class="visually-hidden">Show photo 4: Boardroom table</span></button><button type="button" aria-pressed="false"><span class="visually-hidden">Show photo 5: Curtain wall glazing</span></button><button type="button" aria-pressed="false"><span class="visually-hidden">Show photo 6: Waiting area seating</span></button><button type="button" aria-pressed="false"><span class="visually-hidden">Show photo 7: Roller blinds</span></button><button type="button" aria-pressed="false"><span class="visually-hidden">Show photo 8: Zebra blinds</span></button><button type="button" aria-pressed="false"><span class="visually-hidden">Show photo 9: Blackout blinds</span></button><button type="button" aria-pressed="false"><span class="visually-hidden">Show photo 10: Carpet tiles in a breakout area</span></button></div>
            <button class="cf-btn" type="button" data-cf-next><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg><span class="visually-hidden">Next photo</span></button>
          </div>
        </div>
      </section>

      <section id="why" class="section bg-paper">
        <div class="wrap">
          <div class="why-grid">
            <div class="why-media">
              <div class="frame reveal-img" data-parallax><img src="{{ asset('images/web/testimonials-2.jpg') }}" srcset="{{ asset('images/web/testimonials-2-800.jpg') }} 800w, {{ asset('images/web/testimonials-2.jpg') }} 1600w" sizes="(min-width: 900px) 45vw, 100vw" width="1600" height="900" alt="RAD Best showroom desk with a branded mug, notebook and product catalogue" loading="lazy" decoding="async" /></div>
              <div class="why-chip reveal" style="--d:400ms"><svg class="i" aria-hidden="true"><use href="#i-store"/></svg><div><strong>Visit the Showroom</strong><span>{{ config('radbest.address') }}</span></div></div>
            </div>
            <div>
              <div class="section-head" style="margin-bottom:var(--space-5)">
                <p class="eyebrow reveal">Why RAD Best</p>
                <h2 class="h2 split">One Partner for the <em>Whole Fit-Out</em></h2>
              </div>
              <ol class="why-list">
                <li class="reveal"><h3 class="h4">Six Lines, One Partner</h3><p>Furniture, Lighting, Blinds, Carpet Tiles, Sealant and Façades from one supplier, with one quotation and one delivery schedule.</p></li>
                <li class="reveal" style="--d:80ms"><h3 class="h4">Visit our Showroom</h3><p>See, and compare products at our Garad Mall showroom.</p></li>
                <li class="reveal" style="--d:160ms"><h3 class="h4">Supply and Installation</h3><p>We coordinate delivery and installation so your space is ready when your team moves in.</p></li>
                <li class="reveal" style="--d:240ms"><h3 class="h4">After-Sales Support</h3><p>One team to call after handover for adjustments, additions and repeat orders.</p></li>
              </ol>
            </div>
          </div>
          <!-- Figures below must be confirmed by the client before launch (draft 1 feedback, item 4). -->
          <dl class="stats">
            <div class="reveal"><dt class="visually-hidden">Years of Experience</dt><dd><strong data-count="20">20<sup>+</sup></strong><span>Years of Experience</span></dd></div>
            <div class="reveal" style="--d:80ms"><dt class="visually-hidden">Customers Served</dt><dd><strong data-count="1.8">1.8<sup>k</sup></strong><span>Customers Served</span></dd></div>
            <div class="reveal" style="--d:160ms"><dt class="visually-hidden">Commercial Projects</dt><dd><strong data-count="46">46</strong><span>Commercial Projects</span></dd></div>
            <div class="reveal" style="--d:240ms"><dt class="visually-hidden">Business Lines</dt><dd><strong data-count="6">6</strong><span>Business Lines</span></dd></div>
          </dl>
        </div>
      </section>

      <section id="solutions" class="section">
        <div class="wrap wrap--wide">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">Solutions by Space</p>
              <h2 class="h2 split">Complete Spaces, <em>One Supplier</em></h2>
            </div>
            <p class="lead reveal">Most rooms need more than furniture. See how our six lines come together in the spaces our clients fit out most often.</p>
          </div>
          <div data-spaces class="reveal">
          <div class="spaces-tabs" role="tablist" aria-label="Spaces">
            <button type="button" role="tab" id="tab-executive" aria-controls="panel-executive" aria-selected="true" tabindex="0"><span>01</span>Executive office</button>
            <button type="button" role="tab" id="tab-boardroom" aria-controls="panel-boardroom" aria-selected="false" tabindex="-1"><span>02</span>Boardroom</button>
            <button type="button" role="tab" id="tab-director" aria-controls="panel-director" aria-selected="false" tabindex="-1"><span>03</span>Director's suite</button>
            <button type="button" role="tab" id="tab-lounge" aria-controls="panel-lounge" aria-selected="false" tabindex="-1"><span>04</span>Reception & lounge</button>
          </div>
          <div class="space-panel" id="panel-executive" role="tabpanel" aria-labelledby="tab-executive">
            <div class="space-figure">
              <div class="frame"><img src="{{ asset('images/web/office-pendant.jpg') }}" srcset="{{ asset('images/web/office-pendant-800.jpg') }} 800w, {{ asset('images/web/office-pendant.jpg') }} 1600w" sizes="(min-width: 1000px) 62vw, 100vw" width="1600" height="898" alt="Executive office with a gold LED ring pendant above the desk, a dark marble-front desk, white leather chairs, a grey rug and city views" loading="lazy" decoding="async" /></div>
                <button class="hotspot" type="button" style="--x:40%;--y:9%" aria-expanded="false" aria-controls="hs-executive-4"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Ring pendant light</span></button>
                <div class="hotspot-card" id="hs-executive-4" style="--x:40%;--y:9%" data-v="below">
                  <small>FSL Lighting</small>
                  <strong>Ring Pendant Light</strong>
                  <p>An LED ring pendant that gives the office a striking centerpiece.</p>
                  <a class="link-arrow" href="{{ route('fsl-lighting') }}">Explore FSL Lighting <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:50%;--y:30%" aria-expanded="false" aria-controls="hs-executive-0"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Executive desk and chair</span></button>
                <div class="hotspot-card" id="hs-executive-0" style="--x:50%;--y:30%">
                  <small>Office Furniture</small>
                  <strong>Executive Desk and Chair</strong>
                  <p>Desk, Executive Chair and storage specified as one suite.</p>
                  <a class="link-arrow" href="{{ route('office-furniture') }}">Explore Office Furniture <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:17%;--y:64%" aria-expanded="false" aria-controls="hs-executive-1"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Visitor chairs</span></button>
                <div class="hotspot-card" id="hs-executive-1" style="--x:17%;--y:64%" data-side="left">
                  <small>Office Furniture</small>
                  <strong>Visitor Chairs</strong>
                  <p>Matching visitor seating for meetings at the desk.</p>
                  <a class="link-arrow" href="{{ route('office-furniture') }}">Explore Office Furniture <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:12%;--y:22%" aria-expanded="false" aria-controls="hs-executive-2"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Window blinds</span></button>
                <div class="hotspot-card" id="hs-executive-2" style="--x:12%;--y:22%" data-side="left">
                  <small>Window Blinds</small>
                  <strong>Window Blinds</strong>
                  <p>Roller or Zebra blinds to control glare on screens.</p>
                  <a class="link-arrow" href="{{ route('window-blinds') }}">Explore Window Blinds <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:44%;--y:86%" aria-expanded="false" aria-controls="hs-executive-3"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Carpet tiles</span></button>
                <div class="hotspot-card" id="hs-executive-3" style="--x:44%;--y:86%">
                  <small>Carpet Tiles</small>
                  <strong>Carpet Tiles</strong>
                  <p>Define the desk zone and soften acoustics underfoot.</p>
                  <a class="link-arrow" href="{{ route('carpet-tiles') }}">Explore Carpet Tiles <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
            </div>
            <div class="space-aside">
              <h3 class="h3">Executive Office</h3>
              <p class="muted">A private office that has to impress visitors and work hard all day.</p>
              <ul class="space-list">
                <li><a href="{{ route('office-furniture') }}"><img src="{{ asset('images/web/resources-1-2-800.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>Office Furniture</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
                <li><a href="{{ route('carpet-tiles') }}"><img src="{{ asset('images/web/carpet-2-800.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>Carpet Tiles</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
                <li><a href="{{ route('fsl-lighting') }}"><img src="{{ asset('images/web/linear-1.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>FSL Lighting</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
                <li><a href="{{ route('window-blinds') }}"><img src="{{ asset('images/web/blinds-roller-7-800.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>Window Blinds</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
              </ul>
              <a class="btn btn--dark" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20help%20planning%20a%20executive%20office." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg> Plan this space with us</a>
            </div>
          </div>
          <div class="space-panel" id="panel-boardroom" role="tabpanel" aria-labelledby="tab-boardroom" hidden>
            <div class="space-figure">
              <div class="frame"><img src="{{ asset('images/web/testimonials-3.jpg') }}" srcset="{{ asset('images/web/testimonials-3-800.jpg') }} 800w, {{ asset('images/web/testimonials-3.jpg') }} 1600w" sizes="(min-width: 1000px) 62vw, 100vw" width="1600" height="907" alt="Boardroom table with integrated power points and black leather chairs" loading="lazy" decoding="async" /></div>
                <button class="hotspot" type="button" style="--x:50%;--y:40%" aria-expanded="false" aria-controls="hs-boardroom-0"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Conference table</span></button>
                <div class="hotspot-card" id="hs-boardroom-0" style="--x:50%;--y:40%">
                  <small>Office Furniture</small>
                  <strong>Conference Table</strong>
                  <p>Boardroom tables with integrated power and data access.</p>
                  <a class="link-arrow" href="{{ route('office-furniture') }}">Explore Office Furniture <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:20%;--y:62%" aria-expanded="false" aria-controls="hs-boardroom-1"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Boardroom seating</span></button>
                <div class="hotspot-card" id="hs-boardroom-1" style="--x:20%;--y:62%" data-side="left">
                  <small>Office Furniture</small>
                  <strong>Boardroom Seating</strong>
                  <p>Upholstered meeting chairs on swivel bases.</p>
                  <a class="link-arrow" href="{{ route('office-furniture') }}">Explore Office Furniture <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:78%;--y:12%" aria-expanded="false" aria-controls="hs-boardroom-2"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Feature lighting</span></button>
                <div class="hotspot-card" id="hs-boardroom-2" style="--x:78%;--y:12%" data-side="right" data-v="below">
                  <small>FSL Lighting</small>
                  <strong>Feature Lighting</strong>
                  <p>LED strip and decorative lighting for display walls.</p>
                  <a class="link-arrow" href="{{ route('fsl-lighting') }}">Explore Lighting <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:6%;--y:34%" aria-expanded="false" aria-controls="hs-boardroom-3"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Glazing silicone</span></button>
                <div class="hotspot-card" id="hs-boardroom-3" style="--x:6%;--y:34%" data-side="left">
                  <small>WACKER Sealant</small>
                  <strong>Glazing Silicone</strong>
                  <p>Neutral-cure silicone for glass partitions and frames.</p>
                  <a class="link-arrow" href="{{ route('silicone-sealant') }}">Explore WACKER Sealants <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:92%;--y:52%" aria-expanded="false" aria-controls="hs-boardroom-4"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Carpet tiles</span></button>
                <div class="hotspot-card" id="hs-boardroom-4" style="--x:92%;--y:52%" data-side="right">
                  <small>Carpet Tiles</small>
                  <strong>Carpet Tiles</strong>
                  <p>Zone lounge areas inside large meeting rooms.</p>
                  <a class="link-arrow" href="{{ route('carpet-tiles') }}">Explore Carpet tiles <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
            </div>
            <div class="space-aside">
              <h3 class="h3">Boardroom</h3>
              <p class="muted">Meeting Space where comfort, power access and lighting all matter.</p>
              <ul class="space-list">
                <li><a href="{{ route('office-furniture') }}"><img src="{{ asset('images/web/resources-1-2-800.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>Office Furniture</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
                <li><a href="{{ route('fsl-lighting') }}"><img src="{{ asset('images/web/linear-1.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>FSL Lighting</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
                <li><a href="{{ route('carpet-tiles') }}"><img src="{{ asset('images/web/carpet-2-800.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>Carpet Tiles</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
                <li><a href="{{ route('silicone-sealant') }}"><img src="{{ asset('images/web/wk-bead.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>WACKER Sealant</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
              </ul>
              <a class="btn btn--dark" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20help%20planning%20a%20boardroom." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg> Plan this space with us</a>
            </div>
          </div>
          <div class="space-panel" id="panel-director" role="tabpanel" aria-labelledby="tab-director" hidden>
            <div class="space-figure">
              <div class="frame"><img src="{{ asset('images/web/commercial-1.jpg') }}" srcset="{{ asset('images/web/commercial-1-800.jpg') }} 800w, {{ asset('images/web/commercial-1.jpg') }} 1600w" sizes="(min-width: 1000px) 62vw, 100vw" width="1600" height="905" alt="Director's office with lit timber shelving, a leather executive chair and city views" loading="lazy" decoding="async" /></div>
                <button class="hotspot" type="button" style="--x:62%;--y:22%" aria-expanded="false" aria-controls="hs-director-0"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Integrated LED lighting</span></button>
                <div class="hotspot-card" id="hs-director-0" style="--x:62%;--y:22%">
                  <small>FSL Lighting</small>
                  <strong>Integrated LED Lighting</strong>
                  <p>Warm LED strips that bring shelving and display walls to life.</p>
                  <a class="link-arrow" href="{{ route('fsl-lighting') }}">Explore Lighting <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:50%;--y:50%" aria-expanded="false" aria-controls="hs-director-1"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Executive chair</span></button>
                <div class="hotspot-card" id="hs-director-1" style="--x:50%;--y:50%">
                  <small>Office Furniture</small>
                  <strong>Executive Chair</strong>
                  <p>Leather Executive seating with Tilt and height adjustment.</p>
                  <a class="link-arrow" href="{{ route('office-furniture') }}">Explore Office Furniture <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:76%;--y:84%" aria-expanded="false" aria-controls="hs-director-2"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Executive desk</span></button>
                <div class="hotspot-card" id="hs-director-2" style="--x:76%;--y:84%" data-side="right">
                  <small>Office Furniture</small>
                  <strong>Executive Desk</strong>
                  <p>Desks and Credenzas in Timber and Lacquer finishes.</p>
                  <a class="link-arrow" href="{{ route('office-furniture') }}">Explore Office Furniture <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:8%;--y:22%" aria-expanded="false" aria-controls="hs-director-3"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Window blinds</span></button>
                <div class="hotspot-card" id="hs-director-3" style="--x:8%;--y:22%" data-side="left">
                  <small>Window Blinds</small>
                  <strong>Window Blinds</strong>
                  <p>Keep the view and lose the glare with roller blinds.</p>
                  <a class="link-arrow" href="{{ route('window-blinds') }}">Explore Window Blinds <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:19%;--y:60%" aria-expanded="false" aria-controls="hs-director-4"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Glazing joints</span></button>
                <div class="hotspot-card" id="hs-director-4" style="--x:19%;--y:60%" data-side="left">
                  <small>WACKER Sealant</small>
                  <strong>Glazing Joints</strong>
                  <p>Weatherproof Silicone for Window and Façade joints.</p>
                  <a class="link-arrow" href="{{ route('silicone-sealant') }}">Explore WACKER Sealants <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
            </div>
            <div class="space-aside">
              <h3 class="h3">Director's Suite</h3>
              <p class="muted">Built-in Storage, Integrated Lighting and a desk that anchors the room.</p>
              <ul class="space-list">
                <li><a href="{{ route('office-furniture') }}"><img src="{{ asset('images/web/resources-1-2-800.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>Office Furniture</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
                <li><a href="{{ route('fsl-lighting') }}"><img src="{{ asset('images/web/linear-1.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>FSL Lighting</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
                <li><a href="{{ route('window-blinds') }}"><img src="{{ asset('images/web/blinds-roller-7-800.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>Window Blinds</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
                <li><a href="{{ route('silicone-sealant') }}"><img src="{{ asset('images/web/wk-bead.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>WACKER Sealant</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
              </ul>
              <a class="btn btn--dark" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20help%20planning%20a%20director's%20suite." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg> Plan this space with us</a>
            </div>
          </div>
          <div class="space-panel" id="panel-lounge" role="tabpanel" aria-labelledby="tab-lounge" hidden>
            <div class="space-figure">
              <div class="frame"><img src="{{ asset('images/web/resources-1-1.jpg') }}" srcset="{{ asset('images/web/resources-1-1-800.jpg') }} 800w, {{ asset('images/web/resources-1-1.jpg') }} 1600w" sizes="(min-width: 1000px) 62vw, 100vw" width="1600" height="900" alt="Reception lounge with two tan leather swivel chairs, a side table and planters" loading="lazy" decoding="async" /></div>
                <button class="hotspot" type="button" style="--x:22%;--y:58%" aria-expanded="false" aria-controls="hs-lounge-0"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Lounge seating</span></button>
                <div class="hotspot-card" id="hs-lounge-0" style="--x:22%;--y:58%" data-side="left">
                  <small>Office Furniture</small>
                  <strong>Lounge Seating</strong>
                  <p>Commercial Lounge Chairs for Receptions, Lobbies and Waiting areas.</p>
                  <a class="link-arrow" href="{{ route('office-furniture') }}">Explore Office Furniture <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:52%;--y:52%" aria-expanded="false" aria-controls="hs-lounge-1"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Occasional tables</span></button>
                <div class="hotspot-card" id="hs-lounge-1" style="--x:52%;--y:52%">
                  <small>Office Furniture</small>
                  <strong>Occasional Tables</strong>
                  <p>Side and Coffee tables to complete the seating group.</p>
                  <a class="link-arrow" href="{{ route('office-furniture') }}">Explore Office Furniture <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:42%;--y:36%" aria-expanded="false" aria-controls="hs-lounge-2"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Accent lighting</span></button>
                <div class="hotspot-card" id="hs-lounge-2" style="--x:42%;--y:36%">
                  <small>FSL Lighting</small>
                  <strong>Accent Lighting</strong>
                  <p>Concealed LED lighting for Planters, Counters and Joinery.</p>
                  <a class="link-arrow" href="{{ route('fsl-lighting') }}">Explore Lighting <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
                <button class="hotspot" type="button" style="--x:5%;--y:22%" aria-expanded="false" aria-controls="hs-lounge-3"><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg><span class="visually-hidden">Glass partitions</span></button>
                <div class="hotspot-card" id="hs-lounge-3" style="--x:5%;--y:22%" data-side="left">
                  <small>WACKER Sealant</small>
                  <strong>Glass Partitions</strong>
                  <p>Clear Silicone for glazed partitions and doors.</p>
                  <a class="link-arrow" href="{{ route('silicone-sealant') }}">Explore WACKER sealants <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
            </div>
            <div class="space-aside">
              <h3 class="h3">Reception & Lounge</h3>
              <p class="muted">First impressions for visitors, guests and clients waiting to be seen.</p>
              <ul class="space-list">
                <li><a href="{{ route('office-furniture') }}"><img src="{{ asset('images/web/resources-1-2-800.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>Office Furniture</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
                <li><a href="{{ route('fsl-lighting') }}"><img src="{{ asset('images/web/linear-1.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>FSL Lighting</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
                <li><a href="{{ route('silicone-sealant') }}"><img src="{{ asset('images/web/wk-bead.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /><span>WACKER Sealant</span><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
              </ul>
              <a class="btn btn--dark" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20help%20planning%20a%20reception%20%26%20lounge." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg> Plan this space with us</a>
            </div>
          </div>
          </div>
        </div>
      </section>

      <!-- Reviews Section -->
      <section id="reviews" class="section bg-paper" aria-labelledby="reviews-title">
        <div class="wrap">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">Client reviews</p>
              <h2 class="h2 split" id="reviews-title">Trusted by <em>Businesses</em></h2>
            </div>
            <div class="reviews-badge reveal">
              <svg class="reviews-g" viewBox="0 0 24 24" width="28" height="28" aria-hidden="true"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1Z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23Z" fill="#34A853"/><path d="M5.84 14.09A6.68 6.68 0 0 1 5.5 12c0-.72.13-1.43.34-2.09V7.07H2.18A11 11 0 0 0 1 12c0 1.78.43 3.46 1.18 4.93l3.66-2.84Z" fill="#FBBC05"/><path d="M12 5.38a5.95 5.95 0 0 1 4.21 1.64l3.15-3.15C17.45 1.99 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53Z" fill="#EA4335"/></svg>
              <div>
                <strong>5.0</strong>
                <span class="reviews-stars" aria-label="5 out of 5 stars">★★★★★</span>
                <small>Google Reviews</small>
              </div>
            </div>
          </div>

          <div class="reviews-slider reveal" data-reviews-slider>
            <div class="reviews-track" data-reviews-track>
              <!-- Review 1 -->
              <div class="review-card" data-tilt="5">
                <div class="review-header">
                  <span class="review-avatar" style="background:#E91E63">M</span>
                  <div>
                    <strong class="review-name">Mekdes Kassie</strong>
                    <small class="review-meta">1 review</small>
                  </div>
                </div>
                <div class="review-rating">
                  <span class="review-stars" aria-label="5 stars">★★★★★</span>
                  <time class="review-time">9 months ago</time>
                </div>
                <p class="review-body">I recently purchased office furniture from Rad Best, and the quality is outstanding. The team was incredibly professional, helping with everything from selection to assembly. Thank You RAD BEST</p>
              </div>
              <!-- Review 2 -->
              <div class="review-card" data-tilt="5">
                <div class="review-header">
                  <span class="review-avatar" style="background:#9C27B0">H</span>
                  <div>
                    <strong class="review-name">Hana Acha</strong>
                    <small class="review-meta">2 reviews</small>
                  </div>
                </div>
                <div class="review-rating">
                  <span class="review-stars" aria-label="5 stars">★★★★★</span>
                  <time class="review-time">9 months ago</time>
                </div>
                <p class="review-body">What I like most is the attention to detail strong joints, beautiful colors, and a design that upgrades the whole space. Definitely a smart investment from RadBest</p>
              </div>
              <!-- Review 3 -->
              <div class="review-card" data-tilt="5">
                <div class="review-header">
                  <span class="review-avatar review-avatar--img"><img src="{{ asset('images/web/testimonials-1.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /></span>
                  <div>
                    <strong class="review-name">Habtemariam Demem</strong>
                    <small class="review-meta">2 reviews</small>
                  </div>
                </div>
                <div class="review-rating">
                  <span class="review-stars" aria-label="5 stars">★★★★★</span>
                  <time class="review-time">9 months ago</time>
                </div>
                <p class="review-body">I am extremely satisfied and truly impressed. The service was consistently well maintained and professional.</p>
              </div>
              <!-- Review 4 -->
              <div class="review-card" data-tilt="5">
                <div class="review-header">
                  <span class="review-avatar review-avatar--img"><img src="{{ asset('images/web/resources-1-3.jpg') }}" width="40" height="40" alt="" loading="lazy" decoding="async" /></span>
                  <div>
                    <strong class="review-name">El Du</strong>
                    <small class="review-meta">3 reviews</small>
                  </div>
                </div>
                <div class="review-rating">
                  <span class="review-stars" aria-label="5 stars">★★★★★</span>
                  <time class="review-time">9 months ago</time>
                </div>
                <p class="review-body">I really like the materials they are strong and they also look Nice</p>
              </div>
            </div>
            <!-- Nav arrows -->
            <button class="reviews-arrow reviews-arrow--prev" data-reviews-prev aria-label="Previous review">
              <svg class="i" aria-hidden="true"><use href="#i-arrow-left"/></svg>
            </button>
            <button class="reviews-arrow reviews-arrow--next" data-reviews-next aria-label="Next review">
              <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg>
            </button>
          </div>
          <!-- Dots -->
          <div class="reviews-dots" data-reviews-dots aria-label="Review navigation">
            <button aria-pressed="true" aria-label="Review 1"></button>
            <button aria-pressed="false" aria-label="Review 2"></button>
            <button aria-pressed="false" aria-label="Review 3"></button>
            <button aria-pressed="false" aria-label="Review 4"></button>
          </div>
          <div class="reviews-cta reveal">
            <a class="btn btn--primary" href="https://g.page/r/radbesttrading/review" target="_blank" rel="noopener">Leave a review on Google <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
          </div>
        </div>
      </section>

@include('partials.process')

      <section id="contact" class="section">
        <div class="wrap">
          <div class="contact-grid">
            <div style="display:grid;gap:var(--space-5);align-content:start">
              <p class="eyebrow reveal">Showroom &amp; contact</p>
              <h2 class="h2 split">Talk to Our <em>Team</em></h2>
              <p class="lead reveal">Call, message or visit, whichever is easiest. Tell us about your space and we will recommend the right products from all six lines.</p>
              <div class="channel-cards reveal">
                <a class="channel-card" href="tel:{{ config('radbest.phone_tel') }}"><svg class="i" aria-hidden="true"><use href="#i-phone"/></svg><small>Call</small><strong>{{ config('radbest.phone_display') }}</strong></a>
                <a class="channel-card" href="tel:{{ config('radbest.phone2_tel') }}"><svg class="i" aria-hidden="true"><use href="#i-phone"/></svg><small>Call (secondary)</small><strong>{{ config('radbest.phone2_display') }}</strong></a>
                <a class="channel-card" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I%20have%20an%20enquiry." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg><small>WhatsApp</small><strong>Chat with sales</strong></a>
                <a class="channel-card" href="{{ config('radbest.telegram') }}" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-telegram"/></svg><small>Telegram</small><strong>@radbesttradingplc</strong></a>
                <a class="channel-card" href="mailto:{{ config('radbest.email') }}"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg><small>Email</small><strong>{{ config('radbest.email') }}</strong></a>
              </div>
              <p class="response-note reveal">We aim to reply within one business day.</p>
            </div>
            <div class="showroom-card reveal">
              <div class="map" data-map="https://www.google.com/maps?q=Garad%20Mall%2C%20Wello%20Sefer%2C%20Addis%20Ababa&output=embed">
                <a class="map-load" href="{{ config('radbest.map_link') }}" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-pin"/></svg><strong>RAD Best showroom</strong><span>{{ config('radbest.address') }}<br />Select to load the map</span></a>
              </div>
              <div class="address-row">
                <p>Garad Mall<span>Wello Sefer, Addis Ababa</span></p>
                <a class="btn btn--outline btn--sm" href="{{ config('radbest.map_link') }}" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-pin"/></svg> Get directions</a>
              </div>
            </div>
          </div>

          <a class="quote-link reveal" href="{{ route('request-quote') }}">
            <span><span class="eyebrow">Prefer to write?</span><span class="h3">Contact Us</span></span>
            <span class="plus"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </a>
        </div>
      </section>
@endsection
