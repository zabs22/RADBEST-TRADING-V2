@extends('layouts.app')

@section('content')
      <section class="p-hero">
        <div class="wrap wrap--wide p-hero-grid">
          <div class="p-hero-copy">
            <nav aria-label="Breadcrumb">
              <ol class="crumbs">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('home') }}#lines-title">Business lines</a></li>
                <li><span aria-current="page">WACKER Sealant</span></li>
              </ol>
            </nav>
            <div class="brand-lockup brand-lockup--wacker reveal">
              <span class="brand-mark" aria-hidden="true">WACKER</span>
              <span class="brand-lockup-txt"><strong>Official Exclusive Distributor</strong><small>WACKER® sealants in Ethiopia</small></span>
            </div>
            <h1 class="display split">WACKER® Sealants for <em>Every Joint.</em></h1>
            <p class="lead reveal" style="--d:200ms">Silicone and polymer-based sealing and bonding products for construction, glazing, sanitary work and industrial applications, from the official exclusive WACKER distributor in Ethiopia.</p>
            <div class="p-hero-chips reveal" style="--d:260ms"><a class="chip" href="#grades">GP · General Purpose</a><a class="chip" href="#grades">GS · Sanitary</a><a class="chip" href="#grades">WN · Weather seal</a><a class="chip" href="#grades">HS / HA · Hybrid</a></div>
          </div>
          <div class="p-stage" data-stage data-gallery data-rx="4" data-ry="-9">
            <div class="p-stage-scene" data-scene>
              <div class="p-stage-main" style="--ratio:4 / 5">
                <div class="frame"><img src="{{ asset('images/web/sealant-2.jpg') }}" srcset="{{ asset('images/web/sealant-2-800.jpg') }} 800w, {{ asset('images/web/sealant-2.jpg') }} 960w" sizes="(min-width: 1000px) 46vw, 92vw" width="960" height="1280" alt="Cartridge of WACKER GP general-purpose silicone sealant" fetchpriority="high" decoding="async" /></div>
              </div>
              <div class="p-thumbs" role="group" aria-label="WACKER sealant photos">
                <button type="button" aria-pressed="true" data-src="{{ asset('images/web/sealant-2.jpg') }}" data-srcset="{{ asset('images/web/sealant-2-800.jpg') }} 800w, {{ asset('images/web/sealant-2.jpg') }} 960w" data-alt="Cartridge of WACKER GP general-purpose silicone sealant"><img src="{{ asset('images/web/sealant-2-800.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 1 of 2</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/sealant-1.jpg') }}" data-srcset="{{ asset('images/web/sealant-1-800.jpg') }} 800w, {{ asset('images/web/sealant-1.jpg') }} 1080w" data-alt="WACKER GP general-purpose silicone sealant cartridge, made in Germany"><img src="{{ asset('images/web/sealant-1-800.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 2 of 2</span></button>
              </div>
              <div class="p-stage-tag brand-tag--wacker"><small>Official exclusive distributor</small><strong>WACKER® in Ethiopia</strong></div>
            </div>
          </div>
        </div>
      </section>

      <nav class="subnav" aria-label="On this page">
        <div class="wrap wrap--wide">
          <ul><li><a href="#grades">Sealant grades</a></li><li><a href="#applications">Where it's used</a></li><li><a href="#docs">Datasheets</a></li><li><a href="#process">How we work</a></li><li><a href="#more">Other lines</a></li></ul>
        </div>
      </nav>

      <section id="grades" class="section">
        <div class="wrap">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">WACKER® sealant grades</p>
              <h2 class="h2 split">The Right Grade <em>for the Job</em></h2>
            </div>
            <p class="lead reveal">Choose what you are sealing and we will highlight the grade that fits. Not sure? Send us a photo of the joint on WhatsApp.</p>
          </div>
          <div class="finder" data-finder>
            <div class="finder-chips reveal" role="group" aria-label="What are you sealing?">
              <button type="button" aria-pressed="true" data-match="all">All grades</button>
              <button type="button" aria-pressed="false" data-match="gp">General sealing &amp; bonding</button>
              <button type="button" aria-pressed="false" data-match="gs">Bathrooms &amp; wet areas</button>
              <button type="button" aria-pressed="false" data-match="wn sp">Exterior joints &amp; curtain walls</button>
              <button type="button" aria-pressed="false" data-match="hs">Mirrors, trim &amp; paintable</button>
              <button type="button" aria-pressed="false" data-match="sp">Fire &amp; water-repellent</button>
            </div>
            <ul class="grades">
              <li class="grade reveal" data-grade="gp" style="--d:0ms">
                <div class="grade-head"><span class="grade-code">GP</span><div><h3>WACKER® GP</h3><small>General Purpose · acetoxy silicone</small></div></div>
                <p>A one-part acetoxy silicone sealant for general sealing and bonding, for DIY and commercial work.</p>
                <dl class="grade-dl">
                  <div><dt>Use on</dt><dd>Glass, tiles, ceramics and painted wood</dd></div>
                  <div><dt>Note</dt><dd>Releases acetic acid while curing, so ventilate the area</dd></div>
                  <div class="is-warn"><dt>Not for</dt><dd>Natural stone, marble, concrete or aquariums</dd></div>
                </dl>
                <a class="grade-cta" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%20WACKER%20GP.%0AQuantity%3A" target="_blank" rel="noopener">Enquire about GP <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
              </li>
              <li class="grade reveal" data-grade="gs" style="--d:70ms">
                <div class="grade-head"><span class="grade-code">GS</span><div><h3>WACKER® GS</h3><small>General Sanitary · antifungal acetoxy</small></div></div>
                <p>An antifungal acetoxy silicone sealant for high-humidity and wet areas.</p>
                <dl class="grade-dl">
                  <div><dt>Use in</dt><dd>Bathrooms, showers, sinks and toilets</dd></div>
                  <div><dt>Why</dt><dd>Antifungal formula for wet, humid conditions</dd></div>
                </dl>
                <a class="grade-cta" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%20WACKER%20GS.%0AQuantity%3A" target="_blank" rel="noopener">Enquire about GS <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
              </li>
              <li class="grade reveal" data-grade="wn" style="--d:140ms">
                <div class="grade-head"><span class="grade-code">WN</span><div><h3>WACKER® WN</h3><small>Weather seal Neutral · neutral cure</small></div></div>
                <p>A neutral-cure silicone sealant for exterior and interior joints exposed to the weather.</p>
                <dl class="grade-dl">
                  <div><dt>Use on</dt><dd>Curtain walls, expansion joints and weather-exposed surfaces</dd></div>
                  <div><dt>Where</dt><dd>Exterior and interior joints</dd></div>
                </dl>
                <a class="grade-cta" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%20WACKER%20WN.%0AQuantity%3A" target="_blank" rel="noopener">Enquire about WN <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
              </li>
              <li class="grade reveal" data-grade="hs" style="--d:0ms">
                <div class="grade-head"><span class="grade-code">HS<i>/</i>HA</span><div><h3>WACKER® HS / HA</h3><small>Hybrid sealants &amp; adhesives</small></div></div>
                <p>Hybrid sealants and adhesives for bonding and sealing in one step.</p>
                <dl class="grade-dl">
                  <div><dt>Use for</dt><dd>Mirrors, trim and mounting components</dd></div>
                  <div><dt>Plus</dt><dd>Can be painted over</dd></div>
                </dl>
                <a class="grade-cta" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%20WACKER%20HS%20%2F%20HA%20hybrid%20sealant.%0AQuantity%3A" target="_blank" rel="noopener">Enquire about HS / HA <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
              </li>
              <li class="grade grade--wide reveal" data-grade="sp" style="--d:70ms">
                <div class="grade-head"><span class="grade-code">SP</span><div><h3>Specialty &amp; Façade Grades</h3><small>Tailored solutions</small></div></div>
                <p>Options tailored for façade glazing, fire-retardant requirements, and water-repellent treatment of porous masonry and concrete.</p>
                <dl class="grade-dl">
                  <div><dt>Façade glazing</dt><dd>Grades for glazing on building façades</dd></div>
                  <div><dt>Fire-retardant</dt><dd>For joints with fire requirements</dd></div>
                  <div><dt>Water-repellent</dt><dd>Treatment for porous masonry and concrete</dd></div>
                </dl>
                <a class="grade-cta" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I%20need%20advice%20on%20a%20WACKER%20specialty%20or%20fa%C3%A7ade%20grade.%0AApplication%3A" target="_blank" rel="noopener">Ask for advice <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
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
              <h2 class="h2 split">From Bathrooms to <em>Curtain Walls</em></h2>
              <ul class="apps-list reveal">
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Construction</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Glazing &amp; curtain walls</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Sanitary work</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Expansion joints</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Industrial applications</li>
              </ul>
              <a class="link-arrow reveal" href="{{ route('facade-systems') }}">Pair with our aluminium &amp; glass façade systems <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
            </div>
            <div class="docs-card reveal" id="docs">
              <svg class="i i--lg" aria-hidden="true"><use href="#i-file"/></svg>
              <h3 class="h3">Datasheets &amp; Advice</h3>
              <p class="muted">Ask for technical datasheets for any WACKER grade, or tell us about your joint and we will recommend the right one. We reply on WhatsApp or by email.</p>
              <div class="form-actions">
                <a class="btn btn--primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20please%20send%20me%20WACKER%20sealant%20datasheets." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg> Request on WhatsApp</a>
                <a class="btn btn--outline" href="mailto:{{ config('radbest.email') }}?subject=Datasheet%20request%3A%20WACKER%20sealants&body=Hello%20RAD%20Best%2C%0A%0APlease%20send%20me%20datasheets%20for%20the%20following%20WACKER%20grades%3A%0A%0AThank%20you."><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg> By email</a>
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
            <li class="reveal" style="--d:140ms"><a class="line-tile" href="{{ route('window-blinds') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/blinds-blackout-1.jpg') }}" srcset="{{ asset('images/web/blinds-blackout-1-800.jpg') }} 800w, {{ asset('images/web/blinds-blackout-1.jpg') }} 995w" sizes="(min-width: 900px) 19vw, 50vw" width="995" height="1280" alt="Grey blackout roller blind fitted over a bedroom window" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">03 / 06</span>
            <span class="tile-name">Window Blinds</span>
            <span class="tile-desc">Roller, zebra and venetian blinds for light and privacy.</span>
            <span class="tile-cta">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </a></li>
            <li class="reveal" style="--d:210ms"><a class="line-tile" href="{{ route('carpet-tiles') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/carpet-2.jpg') }}" width="750" height="917" alt="Stacked nylon carpet tiles in charcoal, navy, aqua, sand and grey" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">04 / 06</span>
            <span class="tile-name">Carpet Tiles</span>
            <span class="tile-desc">100% nylon 500 × 500 mm tiles in nine colourways.</span>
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


      <x-cta-band line="WACKER Sealant" wa-text="Hello RAD Best, I'd like a quote for WACKER sealants." subject="Enquiry: WACKER Sealant">Need the Right Sealant? <em>Let's Talk.</em></x-cta-band>
@endsection
