@extends('layouts.app')

@section('content')
      <section class="p-hero fsl-hero">
        <div class="wrap wrap--wide p-hero-grid">
          <div class="p-hero-copy">
            <nav aria-label="Breadcrumb">
              <ol class="crumbs">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('home') }}#lines-title">Business lines</a></li>
                <li><span aria-current="page">FSL Lighting</span></li>
              </ol>
            </nav>
            <div class="fsl-lockup reveal">
              <span class="fsl-mark" aria-hidden="true">FSL</span>
              <span class="fsl-lockup-txt"><strong>Exclusive Importer &amp; Distributor</strong><small>FSL Lighting · Foshan Electrical and Lighting Co., Ltd.</small></span>
            </div>
            <h1 class="display display--long split"><em>FSL Lighting Solutions,</em> Exclusively from RAD&nbsp;Best</h1>
            <p class="lead reveal" style="--d:200ms">RAD Best is the exclusive importer and distributor of FSL, one of China's leading lighting manufacturers, established in 1958. We bring you an extensive range of innovative, energy-efficient and reliable lighting solutions, spanning residential, commercial, outdoor, and smart lighting, alongside a comprehensive selection of electrical products. Whether for homes, offices, commercial developments, industrial facilities or large-scale projects, FSL delivers quality, performance and innovation to meet diverse lighting and electrical needs.</p>
            <div class="p-hero-chips reveal" style="--d:260ms"><a class="chip" href="#residential">Residential</a><a class="chip" href="#commercial">Commercial</a><a class="chip" href="#outdoor">Outdoor</a><a class="chip" href="#smart">Smart</a></div>
          </div>
          <div class="p-stage" data-stage data-gallery data-rx="4" data-ry="-9">
            <div class="p-stage-scene" data-scene>
              <div class="p-stage-main" style="--ratio:1 / 1">
                <div class="frame"><img src="{{ asset('images/web/fsl-auto-h7-led.jpg') }}" width="600" height="600" alt="FSL H7 LED headlight bulb with finned heat sink" fetchpriority="high" decoding="async" /></div>
              </div>
              <div class="p-thumbs" role="group" aria-label="FSL Lighting photos">
                <button type="button" aria-pressed="true" data-src="{{ asset('images/web/fsl-auto-h7-led.jpg') }}" data-srcset="" data-alt="FSL H7 LED headlight bulb with finned heat sink"><img src="{{ asset('images/web/fsl-auto-h7-led.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 1 of 3</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/fsl-auto-h4-led.jpg') }}" data-srcset="" data-alt="FSL H4 LED headlight bulb"><img src="{{ asset('images/web/fsl-auto-h4-led.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 2 of 3</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/fsl-auto-h4-halogen.jpg') }}" data-srcset="" data-alt="FSL H4 halogen headlight bulb"><img src="{{ asset('images/web/fsl-auto-h4-halogen.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 3 of 3</span></button>
              </div>
              <div class="p-stage-tag fsl-tag"><small>Exclusive importer</small><strong>FSL Lighting</strong></div>
            </div>
          </div>
        </div>
      </section>

      <nav class="subnav" aria-label="On this page">
        <div class="wrap wrap--wide">
          <ul><li><a href="#about">About FSL</a></li><li><a href="#lines">Product lines</a></li><li><a href="#range">Featured products</a></li><li><a href="#kelvin">Colour temperature</a></li><li><a href="#process">How we work</a></li><li><a href="#more">Other lines</a></li></ul>
        </div>
      </nav>

      <section id="about" class="section">
        <div class="wrap">
          <div class="about-fsl">
            <div class="about-fsl-copy">
              <p class="eyebrow reveal">About FSL</p>
              <h2 class="h2 split">A Lighting Maker <em>Since 1958</em></h2>
              <p class="lead reveal">Foshan Electrical and Lighting Co., Ltd. (FSL) is headquartered in Foshan, Guangdong, China. It is listed on the Shenzhen Stock Exchange and produces LED, general, smart and automotive lighting.</p>
            </div>
            <dl class="facts">
              <div class="fact reveal" style="--d:0ms"><dt>Founded</dt><dd><strong>1958</strong><span>Foshan, Guangdong, China</span></dd></div>
              <div class="fact reveal" style="--d:80ms"><dt>Exported to</dt><dd><strong data-count="120">120<sup>+</sup></strong><span>countries worldwide</span></dd></div>
              <div class="fact reveal" style="--d:160ms"><dt>Listed</dt><dd><strong>000541</strong><span>Shenzhen Stock Exchange</span></dd></div>
            </dl>
          </div>
        </div>
      </section>

      <section id="lines" class="section bg-paper">
        <div class="wrap">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">FSL product lines</p>
              <h2 class="h2 split">Lighting for <em>Every Space</em></h2>
            </div>
            <p class="lead reveal">From office downlights to 400W floodlights. Tell us the space and we will recommend the right FSL fittings.</p>
          </div>
          <ul class="plines plines--photo">
            <li class="pline reveal" id="residential" style="--d:0ms">
              <figure class="pline-media pline-media--contain"><img src="{{ asset('images/web/fsl-cat-residential.jpg') }}" width="1200" height="750" alt="FSL residential lighting: filament bulb, LED ceiling lamp and candle bulbs" loading="lazy" decoding="async" /></figure>
              <div class="pline-body">
                <span class="pline-ic" aria-hidden="true"><svg class="i"><use href="#i-heart"/></svg></span>
                <h3 class="h4">Residential Lighting</h3>
                <p class="pline-desc">Stylish and energy-efficient lighting solutions designed to enhance comfort, functionality and ambience in every living space.</p>
                <ul class="pline-items"><li>LED Bulbs</li><li>Filament Bulbs</li><li>Ceiling Lamps</li><li>Candle Bulbs</li></ul>
              </div>
            </li>
            <li class="pline reveal" id="commercial" style="--d:80ms">
              <figure class="pline-media pline-media--contain"><img src="{{ asset('images/web/fsl-cat-commercial.jpg') }}" width="1200" height="750" alt="FSL commercial lighting: recessed downlight, track spotlight and LED panel" loading="lazy" decoding="async" /></figure>
              <div class="pline-body">
                <span class="pline-ic" aria-hidden="true"><svg class="i"><use href="#i-building"/></svg></span>
                <h3 class="h4">Commercial Lighting</h3>
                <p class="pline-desc">High-performance lighting solutions for offices, retail spaces, commercial buildings and professional environments.</p>
                <ul class="pline-items"><li>Downlights</li><li>Panel Lights</li><li>Track Lights</li><li>Linear Lights</li><li>LED Tubes</li></ul>
              </div>
            </li>
            <li class="pline reveal" id="outdoor" style="--d:160ms">
              <figure class="pline-media pline-media--contain"><img src="{{ asset('images/web/fsl-cat-outdoor.jpg') }}" width="1200" height="750" alt="FSL outdoor lighting: LED streetlight, 30W IP65 floodlight and street lighting module" loading="lazy" decoding="async" /></figure>
              <div class="pline-body">
                <span class="pline-ic" aria-hidden="true"><svg class="i"><use href="#i-sun"/></svg></span>
                <h3 class="h4">Outdoor Lighting</h3>
                <p class="pline-desc">Reliable and durable lighting solutions designed to illuminate outdoor spaces, building exteriors, landscapes and public environments.</p>
                <ul class="pline-items"><li>Floodlights 10W–400W</li><li>Solar Floodlights</li><li>Streetlights</li></ul>
              </div>
            </li>
            <li class="pline reveal" id="smart" style="--d:240ms">
              <figure class="pline-media pline-media--contain"><img src="{{ asset('images/web/fsl-cat-smart.jpg') }}" width="1200" height="750" alt="FSL smart lighting: RGB ceiling light with remote, RGB downlight and RGB garden floodlights" loading="lazy" decoding="async" /></figure>
              <div class="pline-body">
                <span class="pline-ic" aria-hidden="true"><svg class="i"><use href="#i-sparkle"/></svg></span>
                <h3 class="h4">Smart Lighting</h3>
                <p class="pline-desc">Intelligent lighting solutions that offer greater convenience, flexibility, energy efficiency and control through connected technologies.</p>
                <ul class="pline-items"><li>RGB &amp; Tunable White</li><li>Remote &amp; App Control</li><li>LED Strips</li></ul>
              </div>
            </li>
          </ul>
        </div>
      </section>

      <section class="section" id="range">
        <div class="wrap">
          <div class="range-head">
            <div>
              <p class="eyebrow reveal">Featured products</p>
              <h2 class="h2 split" style="margin-top:12px">Popular FSL <em>Fittings</em></h2>
            </div>
            <p class="lead reveal">A few of the FSL products our clients order most. Ask us for current wattages, availability and carton prices.</p>
          </div>
          <ul class="fsl-range">
            <li class="fsl-card reveal" style="--d:0ms">
              <figure class="fsl-card-media is-cover"><img src="{{ asset('images/web/fsl-packaged.jpg') }}" width="894" height="798" alt="Boxed FSL 7W LED A-bulb on a store shelf" loading="lazy" decoding="async" /><span class="fsl-card-num">01</span></figure>
              <div class="fsl-card-body">
                <h3>LED A-Bulb</h3>
                <p>The everyday bulb for offices, homes, shops and hotels, supplied in FSL retail boxes.</p>
                <ul class="fsl-specs"><li>3W – 24W</li><li>E27 base</li><li>3 colour temperatures</li></ul>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20FSL%20LED%20A-Bulb.%0AWattage%3A%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about FSL LED A-Bulb on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20FSL%20LED%20A-Bulb" aria-label="Email about FSL LED A-Bulb"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </div>
            </li>
            <li class="fsl-card reveal" style="--d:80ms">
              <figure class="fsl-card-media"><img src="{{ asset('images/web/fsl-t-bulb.jpg') }}" width="912" height="432" alt="FSL LED T-bulbs in 4W, 8W, 12W, 16/20W and 25/30W" loading="lazy" decoding="async" /><span class="fsl-card-num">02</span></figure>
              <div class="fsl-card-body">
                <h3>High-Power LED T-Bulb</h3>
                <p>Column-shaped bulbs with high light output for warehouses, workshops, shops and large rooms.</p>
                <ul class="fsl-specs"><li>4W – 30W</li><li>E27 base</li></ul>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20FSL%20LED%20T-Bulb.%0AWattage%3A%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about FSL LED T-Bulb on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20FSL%20LED%20T-Bulb" aria-label="Email about FSL LED T-Bulb"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </div>
            </li>
            <li class="fsl-card reveal" style="--d:160ms">
              <figure class="fsl-card-media"><img src="{{ asset('images/web/fsl-floodlight.jpg') }}" width="720" height="720" alt="FSL slim LED floodlight with adjustable mounting bracket" loading="lazy" decoding="async" /><span class="fsl-card-num">03</span></figure>
              <div class="fsl-card-body">
                <h3>LED Floodlight</h3>
                <p>Floodlights for façades, signage, car parks, compounds and sites, including solar models.</p>
                <ul class="fsl-specs"><li>10W – 400W</li><li>Solar models</li><li>Outdoor use</li></ul>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20FSL%20LED%20Floodlight.%0AWattage%3A%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about FSL LED Floodlight on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20FSL%20LED%20Floodlight" aria-label="Email about FSL LED Floodlight"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </section>

      <section id="kelvin" class="section bg-ink on-dark fsl-kelvin">
        <div class="wrap">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">Colour temperature</p>
              <h2 class="h2 split">Choose the Right <em>White Light</em></h2>
            </div>
            <p class="lead reveal">FSL bulbs come in three shades of white. Choose by the room and what people do in it.</p>
          </div>
          <ul class="k-grid">
            <li class="k-card reveal" style="--k:#ffd59a;--k2:#f3a64e;--kg:rgba(255,176,86,.5);--d:0ms">
              <span class="k-bulb" aria-hidden="true"></span>
              <strong>3000K</strong>
              <h3 class="h4">Warm White</h3>
              <p>Relaxed and welcoming. For lounges, hotel rooms, restaurants and reception areas.</p>
            </li>
            <li class="k-card reveal" style="--k:#fff6e6;--k2:#f1dcb6;--kg:rgba(255,238,204,.45);--d:80ms">
              <span class="k-bulb" aria-hidden="true"></span>
              <strong>4000K</strong>
              <h3 class="h4">Cool White</h3>
              <p>Neutral and clear. For offices, meeting rooms, classrooms and shops.</p>
            </li>
            <li class="k-card reveal" style="--k:#eef5ff;--k2:#b9d3ff;--kg:rgba(185,212,255,.5);--d:160ms">
              <span class="k-bulb" aria-hidden="true"></span>
              <strong>6500K</strong>
              <h3 class="h4">Daylight</h3>
              <p>Bright and crisp. For workshops, warehouses, parking and security lighting.</p>
            </li>
          </ul>
        </div>
      </section>

      <section id="docs" class="section bg-paper">
        <div class="wrap">
          <div class="apps">
            <div style="display:grid;gap:var(--space-5)">
              <p class="eyebrow reveal">Why buy FSL from RAD Best</p>
              <h2 class="h2 split">The Exclusive Source <em>in Ethiopia</em></h2>
              <ul class="fsl-why reveal">
                <li><svg class="i" aria-hidden="true"><use href="#i-shield"/></svg><div><strong>Genuine FSL Products</strong><span>Supplied by the exclusive importer and distributor, in original FSL packaging.</span></div></li>
                <li><svg class="i" aria-hidden="true"><use href="#i-layers"/></svg><div><strong>Bulk and Project Quantities</strong><span>Supply for contractors, developers, resellers and facility managers.</span></div></li>
                <li><svg class="i" aria-hidden="true"><use href="#i-store"/></svg><div><strong>See Them in Person</strong><span>Compare fittings and colour temperatures at our Garad Mall showroom.</span></div></li>
                <li><svg class="i" aria-hidden="true"><use href="#i-building"/></svg><div><strong>One Quotation for the Fit-Out</strong><span>Add FSL lighting to your furniture, flooring, blinds, sealant and façade order.</span></div></li>
              </ul>
            </div>
            <div class="docs-card reveal">
              <svg class="i i--lg" aria-hidden="true"><use href="#i-file"/></svg>
              <h3 class="h3">FSL Catalogue &amp; Price List</h3>
              <p class="muted">Ask for the current FSL catalogue, available wattages and carton prices. We will send them on WhatsApp or by email.</p>
              <div class="form-actions">
                <a class="btn btn--primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20please%20send%20me%20the%20FSL%20lighting%20catalogue%20and%20price%20list." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg> Request on WhatsApp</a>
                <a class="btn btn--outline" href="mailto:{{ config('radbest.email') }}?subject=Catalogue%20request%3A%20FSL%20Lighting"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg> By email</a>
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
            <li class="reveal" style="--d:70ms"><a class="line-tile" href="{{ route('window-blinds') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/blinds-blackout-1.jpg') }}" srcset="{{ asset('images/web/blinds-blackout-1-800.jpg') }} 800w, {{ asset('images/web/blinds-blackout-1.jpg') }} 995w" sizes="(min-width: 900px) 19vw, 50vw" width="995" height="1280" alt="Grey blackout roller blind fitted over a bedroom window" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">03 / 06</span>
            <span class="tile-name">Window Blinds</span>
            <span class="tile-desc">Roller, zebra and venetian blinds for light and privacy.</span>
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


      <x-cta-band line="FSL Lighting" wa-text="Hello RAD Best, I'd like a quote for FSL lighting." subject="Enquiry: FSL Lighting">Need FSL Lighting? <em>Let's Talk.</em></x-cta-band>
@endsection
