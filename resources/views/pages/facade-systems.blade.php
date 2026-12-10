@extends('layouts.app')

@section('content')
      <section class="p-hero facade-hero">
        <div class="wrap wrap--wide p-hero-grid">
          <div class="p-hero-copy">
            <nav aria-label="Breadcrumb">
              <ol class="crumbs">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('home') }}#lines-title">Business lines</a></li>
                <li><span aria-current="page">Façade Systems</span></li>
              </ol>
            </nav>
            <p class="eyebrow reveal">Business line 06 / 06</p>
            <h1 class="display split">Architectural Façades in <em>Aluminium &amp; Glass.</em></h1>
            <p class="lead reveal" style="--d:200ms">Aluminium and glass systems for the building envelope and the spaces inside it: curtain walls, windows and doors, shopfronts and glass partitions for commercial and institutional buildings.</p>
            <div class="p-hero-chips reveal" style="--d:260ms"><a class="chip" href="#systems">Curtain walls</a><a class="chip" href="#systems">Windows &amp; doors</a><a class="chip" href="#systems">Shopfronts</a><a class="chip" href="#systems">Glass partitions</a></div>
          </div>
          <div class="p-stage" data-stage data-gallery data-rx="4" data-ry="-9">
            <div class="p-stage-scene" data-scene>
              <div class="p-stage-main" style="--ratio:4 / 4.6">
                <div class="frame"><img src="{{ asset('images/web/facade-1.jpg') }}" width="960" height="720" alt="Glass curtain-wall tower seen from below against a blue sky" fetchpriority="high" decoding="async" /></div>
              </div>
              <div class="p-thumbs" role="group" aria-label="Façade photos">
                <button type="button" aria-pressed="true" data-src="{{ asset('images/web/facade-1.jpg') }}" data-srcset="" data-alt="Glass curtain-wall tower seen from below against a blue sky"><img src="{{ asset('images/web/facade-1.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 1 of 2</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/facade-2.jpg') }}" data-srcset="" data-alt="Curved glass curtain wall reflecting the sky"><img src="{{ asset('images/web/facade-2.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 2 of 2</span></button>
              </div>
              <div class="p-stage-tag"><small>Aluminium &amp; glass</small><strong>Façade Systems</strong></div>
            </div>
          </div>
        </div>
      </section>

      <nav class="subnav" aria-label="On this page">
        <div class="wrap wrap--wide">
          <ul><li><a href="#systems">Systems</a></li><li><a href="#why-facade">Why aluminium &amp; glass</a></li><li><a href="#delivery">Project delivery</a></li><li><a href="#process">How we work</a></li><li><a href="#more">Other lines</a></li></ul>
        </div>
      </nav>

      <section id="systems" class="section">
        <div class="wrap">
          <div class="range-head">
            <div>
              <p class="eyebrow reveal">Aluminium &amp; glass systems</p>
              <h2 class="h2 split" style="margin-top:12px">Systems <em>We Deliver</em></h2>
            </div>
            <p class="lead reveal">Tell us about the building and we will recommend the right system for performance, appearance and budget.</p>
          </div>
          <ul class="sys-grid">
            <li class="sys sys--lg reveal" style="--d:0ms">
              <figure class="sys-media"><img src="{{ asset('images/web/facade-2.jpg') }}" width="960" height="720" alt="Curved glass curtain wall reflecting the sky" loading="lazy" decoding="async" /></figure>
              <div class="sys-body">
                <span class="sys-num">01</span>
                <h3>Curtain Wall Systems</h3>
                <p>Continuous aluminium-framed glass façades for offices, hotels, banks and mixed-use towers.</p>
              </div>
            </li>
            <li class="sys reveal" style="--d:80ms">
              <figure class="sys-media"><img src="{{ asset('images/web/facade-3.jpg') }}" width="960" height="720" alt="Aluminium-framed windows set in a panelled façade" loading="lazy" decoding="async" /></figure>
              <div class="sys-body">
                <span class="sys-num">02</span>
                <h3>Aluminium Windows &amp; Doors</h3>
                <p>Casement, sliding and fixed windows and entrance doors in aluminium frames.</p>
              </div>
            </li>
            <li class="sys reveal" style="--d:160ms">
              <figure class="sys-media"><img src="{{ asset('images/web/facade-4.jpg') }}" width="960" height="686" alt="Façade with rows of vertical aluminium fins" loading="lazy" decoding="async" /></figure>
              <div class="sys-body">
                <span class="sys-num">03</span>
                <h3>Cladding &amp; Sun Shading</h3>
                <p>Aluminium panels and fins that shape the façade and control glare and heat.</p>
              </div>
            </li>
            <li class="sys sys--text reveal" style="--d:240ms">
              <div class="sys-body">
                <span class="sys-num">04</span>
                <h3>Shopfronts &amp; Glass Partitions</h3>
                <p>Glazed shopfronts, entrances and interior glass partitions for offices and retail.</p>
                <a class="link-arrow" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%20shopfronts%20or%20glass%20partitions." target="_blank" rel="noopener">Discuss your project <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
              </div>
            </li>
          </ul>
        </div>
      </section>

      <section id="why-facade" class="section bg-ink on-dark facade-why">
        <div class="wrap">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">Why aluminium &amp; glass</p>
              <h2 class="h2 split">Light, Durable and <em>Built to Last</em></h2>
            </div>
            <p class="lead reveal">Aluminium and glass give buildings a modern, open look and stand up well to sun and rain.</p>
          </div>
          <ul class="glass-grid">
            <li class="glass reveal" style="--d:0ms"><span class="glass-ic" aria-hidden="true"><svg class="i"><use href="#i-sun"/></svg></span><h3 class="h4">Natural Light</h3><p>Large glazed areas bring daylight deep into offices and public spaces.</p></li>
            <li class="glass reveal" style="--d:80ms"><span class="glass-ic" aria-hidden="true"><svg class="i"><use href="#i-shield"/></svg></span><h3 class="h4">Durable Frames</h3><p>Aluminium doesn't rot or warp, and it needs little maintenance.</p></li>
            <li class="glass reveal" style="--d:160ms"><span class="glass-ic" aria-hidden="true"><svg class="i"><use href="#i-layers"/></svg></span><h3 class="h4">Design Freedom</h3><p>Slim profiles, many finishes and glass types to match the architecture.</p></li>
            <li class="glass reveal" style="--d:240ms"><span class="glass-ic" aria-hidden="true"><svg class="i"><use href="#i-check"/></svg></span><h3 class="h4">Weather-Tight</h3><p>Joints sealed with WACKER® weather seal for long-term protection.</p></li>
          </ul>
        </div>
      </section>

      <section id="delivery" class="section bg-paper">
        <div class="wrap">
          <div class="apps">
            <div style="display:grid;gap:var(--space-5)">
              <p class="eyebrow reveal">Project delivery</p>
              <h2 class="h2 split">One Partner from <em>Drawings to Sealing</em></h2>
              <ul class="apps-list reveal">
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Office buildings</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Hotels</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Banks</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Retail &amp; showrooms</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Institutional buildings</li>
              </ul>
              <a class="link-arrow reveal" href="{{ route('silicone-sealant') }}">Sealed with WACKER® WN weather seal <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
            </div>
            <div class="docs-card reveal" id="docs">
              <svg class="i i--lg" aria-hidden="true"><use href="#i-file"/></svg>
              <h3 class="h3">Send Us Your Drawings</h3>
              <p class="muted">Share architectural drawings, elevations or photos of the site and we will prepare a recommendation and quotation.</p>
              <div class="form-actions">
                <a class="btn btn--primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quotation%20for%20a%20fa%C3%A7ade%20project.%20I%20will%20share%20the%20drawings." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg> Share on WhatsApp</a>
                <a class="btn btn--outline" href="mailto:{{ config('radbest.email') }}?subject=Fa%C3%A7ade%20project%20enquiry&body=Hello%20RAD%20Best%2C%0A%0AProject%3A%0ALocation%3A%0ASystems%20needed%3A%0A%0AI%20have%20attached%20drawings%2Fphotos."><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg> Email drawings</a>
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
            <li class="reveal" style="--d:280ms"><a class="line-tile" href="{{ route('silicone-sealant') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/sealant-2.jpg') }}" srcset="{{ asset('images/web/sealant-2-800.jpg') }} 800w, {{ asset('images/web/sealant-2.jpg') }} 960w" sizes="(min-width: 900px) 19vw, 50vw" width="960" height="1280" alt="Cartridge of WACKER GP general-purpose silicone sealant" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">05 / 06</span>
            <span class="tile-name">WACKER Sealant</span>
            <span class="tile-desc">Official WACKER® distributor: GP, GS, WN, hybrid and façade grades.</span>
            <span class="tile-cta">Explore <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </a></li>
          </ul>
        </div>
      </section>


      <x-cta-band line="Façade Systems" wa-text="Hello RAD Best, I'd like to discuss a façade project." subject="Enquiry: Façade Systems">Planning a Façade? <em>Let's Talk.</em></x-cta-band>
@endsection
