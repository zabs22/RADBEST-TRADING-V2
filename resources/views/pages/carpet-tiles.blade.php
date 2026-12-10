@extends('layouts.app')

@section('content')
      <section class="p-hero">
        <div class="wrap wrap--wide p-hero-grid">
          <div class="p-hero-copy">
            <nav aria-label="Breadcrumb">
              <ol class="crumbs">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('home') }}#lines-title">Business lines</a></li>
                <li><span aria-current="page">Carpet Tiles</span></li>
              </ol>
            </nav>
            <p class="eyebrow reveal">Business line 04 / 06</p>
            <h1 class="display split">Carpet Tiles That <em>Look New for Years.</em></h1>
            <p class="lead reveal" style="--d:200ms">Modular carpet tiles cut in the factory into 500 × 500 mm squares. Each tile is laid on its own, so if one gets damaged or stained, you replace just that tile.</p>
            <ul class="spec-row reveal" style="--d:260ms">
              <li><strong>500×500</strong><span>mm tiles</span></li>
              <li><strong>100%</strong><span>nylon yarn</span></li>
              <li><strong data-count="9">9</strong><span>colourways</span></li>
              <li><strong data-count="4">4</strong><span>laying patterns</span></li>
            </ul>
          </div>
          <div class="p-stage" data-stage data-gallery data-rx="4" data-ry="-9">
            <div class="p-stage-scene" data-scene>
              <div class="p-stage-main" style="--ratio:4 / 5">
                <div class="frame"><img src="{{ asset('images/web/carpet-2.jpg') }}" width="750" height="917" alt="Stacked nylon carpet tiles in charcoal, navy, aqua, sand and grey" fetchpriority="high" decoding="async" /></div>
              </div>
              <div class="p-thumbs" role="group" aria-label="Carpet Tiles photos">
                <button type="button" aria-pressed="true" data-src="{{ asset('images/web/carpet-2.jpg') }}" data-srcset="" data-alt="Stacked nylon carpet tiles in charcoal, navy, aqua, sand and grey"><img src="{{ asset('images/web/carpet-2-800.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 1 of 2</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/carpet-1.jpg') }}" data-srcset="" data-alt="Carpet tile samples fanned out on a timber floor"><img src="{{ asset('images/web/carpet-1-800.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 2 of 2</span></button>
              </div>
              <div class="p-stage-tag"><small>See and feel the samples</small><strong>Garad Mall Showroom</strong></div>
            </div>
          </div>
        </div>
      </section>

      <nav class="subnav" aria-label="On this page">
        <div class="wrap wrap--wide">
          <ul><li><a href="#modular">Why modular</a></li><li><a href="#features">Why our tiles</a></li><li><a href="#lab">Colours &amp; patterns</a></li><li><a href="#applications">Where it works</a></li><li><a href="#process">How we work</a></li><li><a href="#more">Other lines</a></li></ul>
        </div>
      </nav>

      <section id="modular" class="section">
        <div class="wrap">
          <div class="modular modular--photo">
            <div class="frame reveal-img modular-photo"><img src="{{ asset('images/web/carpet-office-4.jpg') }}" width="631" height="766" alt="Office lounge and breakout area laid with grey patterned carpet tiles" loading="lazy" decoding="async" /></div>
            <div class="modular-main">
            <div class="modular-copy">
              <p class="eyebrow reveal">Why modular</p>
              <h2 class="h2 split">One Tile Damaged? <em>Replace One Tile.</em></h2>
              <p class="lead reveal">Carpet tiles are laid one by one instead of rolling out a single continuous carpet. That changes how a floor is delivered, installed and maintained.</p>
            </div>
            <ol class="modular-steps">
              <li class="reveal" style="--d:0ms"><span class="ms-num">01</span><div><h3 class="h4">Delivered by the Carton</h3><p>Tiles arrive and are installed carton by carton, which makes logistics simpler.</p></div></li>
              <li class="reveal" style="--d:90ms"><span class="ms-num">02</span><div><h3 class="h4">Faster Installation, Less Waste</h3><p>Tiles are cut to fit irregular floor plans with far less waste than broadloom carpet.</p></div></li>
              <li class="reveal" style="--d:180ms"><span class="ms-num">03</span><div><h3 class="h4">Replace Only What's Damaged</h3><p>A stained or worn tile is lifted out and swapped, and the rest of the floor stays as it is.</p></div></li>
            </ol>
            </div>
          </div>
        </div>
      </section>

      <section id="features" class="section bg-paper">
        <div class="wrap">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">Why our tiles stand apart</p>
              <h2 class="h2 split">100% Nylon. <em>Made to Last.</em></h2>
            </div>
            <p class="lead reveal">Built for busy offices, with a face yarn and backing that keep the floor flat, clean and fresh-looking for years.</p>
          </div>
          <div class="feat-photos">
            <div class="frame reveal-img"><img src="{{ asset('images/web/carpet-office-3.jpg') }}" width="636" height="680" alt="Reception area with sand-coloured carpet tiles in front of a timber reception desk" loading="lazy" decoding="async" /></div>
            <div class="frame reveal-img"><img src="{{ asset('images/web/carpet-office-2.jpg') }}" width="496" height="643" alt="Open-plan workstations on grey carpet tiles" loading="lazy" decoding="async" /></div>
          </div>
          <ul class="feat-grid">
            <li class="feat reveal" style="--d:0ms">
              <span class="feat-ic" aria-hidden="true"><svg class="i"><use href="#i-layers"/></svg></span>
              <h3 class="h4">100% Nylon Face Yarn</h3>
              <p>Nylon springs back after being crushed by foot traffic and furniture, so the pile recovers instead of flattening. It wears better than ordinary polypropylene carpet.</p>
            </li>
            <li class="feat reveal" style="--d:70ms">
              <span class="feat-ic" aria-hidden="true"><svg class="i"><use href="#i-shield"/></svg></span>
              <h3 class="h4">Waterproof PVC Backing</h3>
              <p>The heavy backing keeps tiles flat and stable. They won't shrink, curl or warp, even in large open-plan areas.</p>
            </li>
            <li class="feat reveal" style="--d:140ms">
              <span class="feat-ic" aria-hidden="true"><svg class="i"><use href="#i-check"/></svg></span>
              <h3 class="h4">Easy to Keep Clean</h3>
              <p>The tiles resist dirt and spills and clean up easily, which keeps maintenance costs down.</p>
            </li>
            <li class="feat reveal" style="--d:0ms">
              <span class="feat-ic" aria-hidden="true"><svg class="i"><use href="#i-sun"/></svg></span>
              <h3 class="h4">Colour That Lasts</h3>
              <p>UV-resistant yarn holds its colour in sunlight, and colour stays consistent between batches, so future reorders match.</p>
            </li>
            <li class="feat reveal" style="--d:70ms">
              <span class="feat-ic" aria-hidden="true"><svg class="i"><use href="#i-heart"/></svg></span>
              <h3 class="h4">Safe and Comfortable</h3>
              <p>Antistatic, anti-slip and with reduced flammability. Softer and quieter underfoot than hard flooring.</p>
            </li>
            <li class="feat reveal" style="--d:140ms">
              <span class="feat-ic" aria-hidden="true"><svg class="i"><use href="#i-sparkle"/></svg></span>
              <h3 class="h4">No Fuzzing or Pilling</h3>
              <p>The yarn stays neat for the life of the floor.</p>
            </li>
          </ul>
        </div>
      </section>

      <section id="lab" class="section">
        <div class="wrap">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">Colour and design</p>
              <h2 class="h2 split">Nine Colourways, <em>Four Ways to Lay Them</em></h2>
            </div>
            <p class="lead reveal">Mostly warm mustard and neutral grey tones that suit almost any interior. Try a colour and a laying pattern below, and tap any tile to see how easily it is replaced.</p>
          </div>
          <div class="lab reveal" data-tilelab>
            <div class="lab-floor-wrap">
              <div class="lab-floor" data-pattern="monolithic" style="--tc:#c39a3c" aria-hidden="true"></div>
              <p class="lab-hint" aria-hidden="true"><svg class="i"><use href="#i-plus"/></svg>Tap a tile to replace it</p>
            </div>
            <div class="lab-panel">
              <div class="lab-group">
                <p class="lab-label">Laying pattern</p>
                <div class="lab-patterns" role="group" aria-label="Laying pattern">
                  <button type="button" aria-pressed="true" data-pattern="monolithic"><span class="pat-ic pat-ic--mono" aria-hidden="true"></span>Monolithic</button>
                  <button type="button" aria-pressed="false" data-pattern="ashlar"><span class="pat-ic pat-ic--ashlar" aria-hidden="true"></span>Ashlar</button>
                  <button type="button" aria-pressed="false" data-pattern="brick"><span class="pat-ic pat-ic--brick" aria-hidden="true"></span>Brick</button>
                  <button type="button" aria-pressed="false" data-pattern="quarter"><span class="pat-ic pat-ic--quarter" aria-hidden="true"></span>Quarter-Turn</button>
                </div>
                <p class="lab-desc" data-lab-desc aria-live="polite">All tiles face the same direction for a smooth, continuous look.</p>
              </div>
              <div class="lab-group">
                <p class="lab-label">Colourway <span data-lab-colour>01</span></p>
                <div class="lab-swatches" role="group" aria-label="Colourway">
                  <button type="button" aria-pressed="true" style="--sw:#c39a3c"><span class="visually-hidden">Colourway 1, Mustard</span></button>
                  <button type="button" aria-pressed="false" style="--sw:#d6b56a"><span class="visually-hidden">Colourway 2, Light Mustard</span></button>
                  <button type="button" aria-pressed="false" style="--sw:#a77a26"><span class="visually-hidden">Colourway 3, Deep Mustard</span></button>
                  <button type="button" aria-pressed="false" style="--sw:#c8b89a"><span class="visually-hidden">Colourway 4, Sand</span></button>
                  <button type="button" aria-pressed="false" style="--sw:#a39a8c"><span class="visually-hidden">Colourway 5, Warm Grey</span></button>
                  <button type="button" aria-pressed="false" style="--sw:#b9bbbb"><span class="visually-hidden">Colourway 6, Light Grey</span></button>
                  <button type="button" aria-pressed="false" style="--sw:#8a8d8f"><span class="visually-hidden">Colourway 7, Mid Grey</span></button>
                  <button type="button" aria-pressed="false" style="--sw:#5f6366"><span class="visually-hidden">Colourway 8, Dark Grey</span></button>
                  <button type="button" aria-pressed="false" style="--sw:#3b3e41"><span class="visually-hidden">Colourway 9, Charcoal</span></button>
                </div>
                <p class="lab-note">Colours on screen are indicative. See and feel the real samples at our showroom.</p>
              </div>
              <a class="btn btn--dark" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20carpet%20tile%20samples%20and%20a%20quote." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg> Ask for samples</a>
            </div>
          </div>
        </div>
      </section>

      <section id="applications" class="section bg-paper">
        <div class="wrap">
          <div class="apps">
            <div style="display:grid;gap:var(--space-5)">
              <p class="eyebrow reveal">Where it works best</p>
              <h2 class="h2 split">Specified for <em>Busy Floors</em></h2>
              <ul class="apps-list reveal">
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Corporate offices</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Boardrooms</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Receptions</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Open-plan workstations</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Hospitality spaces</li>
              </ul>
            </div>
            <div class="docs-card reveal" id="docs">
              <svg class="i i--lg" aria-hidden="true"><use href="#i-store"/></svg>
              <h3 class="h3">See and Feel the Samples</h3>
              <p class="muted">Visit our Garad Mall showroom to compare colourways and laying patterns, or contact our team.</p>
              <div class="form-actions">
                <a class="btn btn--primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20project%20quote%20for%20carpet%20tiles.%0AFloor%20area%20(m%C2%B2)%3A%0ALocation%3A" target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg> Contact us</a>
                <a class="btn btn--outline" href="{{ config('radbest.map_link') }}" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-pin"/></svg> Showroom directions</a>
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


      <x-cta-band line="Carpet Tiles" wa-text="Hello RAD Best, I'd like a quote for carpet tiles." subject="Enquiry: Carpet Tiles">Planning a New Floor? <em>Let's Talk.</em></x-cta-band>
@endsection
