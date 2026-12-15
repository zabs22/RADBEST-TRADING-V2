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
            <div class="p-hero-chips reveal" style="--d:260ms"><a class="chip" href="#grades">GP · General Purpose</a><a class="chip" href="#grades">GP+ · Sanitary</a><a class="chip" href="#grades">WN · Weatherseal</a><a class="chip" href="#grades">405 · Façade</a><a class="chip" href="#grades">SG79 · Structural</a></div>
          </div>
          <div class="p-stage" data-stage data-gallery data-rx="4" data-ry="-9">
            <div class="p-stage-scene" data-scene>
              <div class="p-stage-main" style="--ratio:4 / 5">
                <div class="frame"><img src="{{ asset('images/web/wk-lineup.jpg') }}" srcset="{{ asset('images/web/wk-lineup-800.jpg') }} 800w, {{ asset('images/web/wk-lineup.jpg') }} 1000w" sizes="(min-width: 1000px) 46vw, 92vw" width="1000" height="1290" alt="WACKER GP, GP+, GP-N and WN silicone sealant cartridges in a row" fetchpriority="high" decoding="async" /></div>
              </div>
              <div class="p-thumbs" role="group" aria-label="WACKER sealant photos">
                <button type="button" aria-pressed="true" data-src="{{ asset('images/web/wk-lineup.jpg') }}" data-srcset="{{ asset('images/web/wk-lineup-800.jpg') }} 800w, {{ asset('images/web/wk-lineup.jpg') }} 1000w" data-alt="WACKER GP, GP+, GP-N and WN silicone sealant cartridges in a row"><img src="{{ asset('images/web/wk-lineup-800.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 1 of 5</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/wk-bead.jpg') }}" data-srcset="{{ asset('images/web/wk-bead.jpg') }} 831w" data-alt="Bead of silicone sealant being applied along a joint"><img src="{{ asset('images/web/wk-bead.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 2 of 5</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/wk-skyline.jpg') }}" data-srcset="{{ asset('images/web/wk-skyline.jpg') }} 831w" data-alt="Glass towers along a city skyline, typical of WACKER sealant projects"><img src="{{ asset('images/web/wk-skyline.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 3 of 5</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/wk-facade.jpg') }}" data-srcset="{{ asset('images/web/wk-facade.jpg') }} 829w" data-alt="Curved stone and glass building façade seen from below"><img src="{{ asset('images/web/wk-facade.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 4 of 5</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/wk-lineup-2.jpg') }}" data-srcset="{{ asset('images/web/wk-lineup-2-800.jpg') }} 800w, {{ asset('images/web/wk-lineup-2.jpg') }} 1000w" data-alt="WACKER 130, GM, 405 and 460 silicone sealant cartridges in a row"><img src="{{ asset('images/web/wk-lineup-2-800.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 5 of 5</span></button>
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

      @php
        $wkProducts = [
          'gp'      => ['GP', 'General Purpose', 'Acetoxy', '280 ml cartridge', 'Transparent, white, black, grey, beige, bronze, champagne, brown, red, aluminium', 'Quick skin-over; sticks to glass, ceramic tiles, many plastics and most paints.'],
          'gp-n'    => ['GP-N', 'General Purpose Neutral', 'Oxime', '270 ml cartridge', 'Transparent, white, black, grey, bronze, brown', 'Internal connection and expansion joints; suits alkaline substrates like concrete and mortar.'],
          'gp-plus' => ['GP+', 'General Sanitary', 'Acetoxy', '280 ml cartridge', 'Transparent, white, black, beige, brown', 'Anti-fungal formula for high-humidity areas where mildew resistance is a must.'],
          'vs'      => ['VS', 'Acrylic Sealant', 'Water-based acrylic', '270 ml cartridge', 'White', 'Paintable once dry; for internal cracks and joints with little or no movement.'],
          '130'     => ['130', 'Glass & Glazing', 'Acetoxy', '310 ml cartridge', 'Transparent, white, black, grey', 'Developed for glass construction and the window manufacturing industry.'],
          'gm'      => ['GM', 'Glazing & Metal', 'Alkoxy (neutral)', '300 ml cartridge · 600 ml sausage', 'Transparent, white, black, brown', 'For glazing and metal that cannot tolerate acetoxy curing; low-stress joints.'],
          'cs'      => ['CS', 'Construction Seal', 'Alkoxy (neutral)', '300 ml cartridge · 600 ml sausage', 'White, black, grey, ivory', 'Seals glazing-to-frame and general construction joints; almost odourless, matte finish.'],
          '405'     => ['405', 'Façade Sealant', 'Alkoxy (neutral)', '310 ml cartridge · 600 ml sausage', 'White, black, grey, brown', 'Frames, transoms, mullions and perimeter joints; ±50% movement capability.'],
          'wn'      => ['WN', 'Weatherseal Neutral', 'Oxime (neutral)', '300 ml cartridge · 600 ml sausage', 'Transparent, white, black, grey, dark grey, beige, bronze, champagne, brown, kaki', 'Outstanding weather resistance for exterior and curtain-wall joints; ±50% movement.'],
          '465'     => ['465', 'Façade Fire Retardant', 'Alkoxy (neutral)', '310 ml cartridge', 'White, black, grey', 'Flame-retardant joint sealing with fire resistance of E/EI 240 (4 h).'],
          'sg79'    => ['SG79', 'Structural Glazing', 'Alkoxy (neutral)', '600 ml sausage', 'Black', 'High-strength, UV-stable; certified to ASTM C1184 for structural glazing.'],
          '120'     => ['120', 'Food Contact', 'Acetoxy', '310 ml cartridge', 'Transparent, white', 'Suitable for food contact (FDA 21 CFR 177.1210 and 177.2600); NSF/ANSI 51 listed.'],
          '121'     => ['121', 'Aquarium', 'Acetoxy', '310 ml cartridge', 'Transparent, black', 'High-viscosity paste for assembling aquariums to DIN 32 622 (bond line 1 mm or more).'],
          '460'     => ['460', 'Natural Stone', null, '310 ml cartridge', 'Transparent, white, black, grey, beige', 'Non-staining and mold retardant on marble, granite, sandstone and quartzite.'],
        ];
        $wkCats = [
          'general'    => ['General Purpose', 'Everyday sealing and bonding for DIY and general industrial work.', 'wk-app-gp', ['gp', 'gp-n']],
          'sanitary'   => ['Sanitary & Wet Areas', 'Anti-fungal sealing for bathrooms, showers and other humid rooms.', 'wk-app-gp-plus', ['gp-plus']],
          'paintable'  => ['Paintable & Crack Repair', 'Water-based acrylic for internal cracks and joints you want to paint over.', 'wk-app-vs', ['vs']],
          'glazing'    => ['Glass & Glazing', 'Sealing and bonding where glass meets frames and metal, including window manufacturing.', 'wk-app-gp-n', ['130', 'gm']],
          'facade'     => ['Façade & Construction', 'Neutral-cure sealants for expansion joints, curtain walls and perimeter sealing.', 'wk-app-405', ['cs', '405', 'wn']],
          'fire'       => ['Fire Retardant', 'Façade sealing for joints that carry a fire-resistance requirement.', 'wk-facade', ['465']],
          'structural' => ['Structural Glazing', 'A high-strength black sealant that bonds glass to the building structure.', 'wk-app-sg79', ['sg79']],
          'food'       => ['Food Contact', 'For commercial kitchens and food-handling areas that need food-safe joints.', 'wk-app-120', ['120']],
          'aquarium'   => ['Aquarium', 'Rapid-strength sealant for joints under high mechanical load, such as aquarium tanks.', 'wk-app-121', ['121']],
          'stone'      => ['Natural Stone', 'Sealing marble, granite, sandstone and quartzite without staining the edges.', 'wk-app-460', ['460']],
        ];
        $wkCount = collect($wkCats)->sum(fn ($c) => count($c[3]));
      @endphp
      <section id="grades" class="section">
        <div class="wrap wrap--wide">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">WACKER® sealant range</p>
              <h2 class="h2 split">The Right Sealant <em>for the Job</em></h2>
            </div>
            <p class="lead reveal">{{ count($wkCats) }} categories, {{ $wkCount }} products. Pick what you are sealing and we will highlight the grade that fits. Not sure? Send us a photo of the joint on WhatsApp.</p>
          </div>
          <div class="finder" data-finder>
            <div class="finder-chips reveal" role="group" aria-label="What are you sealing?">
              <button type="button" aria-pressed="true" data-match="all">All categories</button>
              @foreach ($wkCats as $ck => $c)
              <button type="button" aria-pressed="false" data-match="{{ $ck }}">{{ $c[0] }}</button>
              @endforeach
            </div>
            <ul class="wcats">
              @foreach ($wkCats as $ck => $c)
              <li class="wcat reveal" id="cat-{{ $ck }}" data-grade="{{ $ck }}" style="--d:{{ ($loop->index % 2) * 70 }}ms">
                <div class="wcat-media">
                  <img class="wcat-photo" src="{{ asset('images/web/'.$c[2].'.jpg') }}" alt="" loading="lazy" decoding="async" />
                  <span class="wcat-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                  <span class="wcat-packs">
                    @foreach ($c[3] as $pk)
                    <img class="{{ $pk === 'sg79' ? 'is-wide' : '' }}" src="{{ asset('images/web/wk-prod-'.$pk.'.webp') }}" alt="WACKER {{ $wkProducts[$pk][0] }} sealant" loading="lazy" decoding="async" />
                    @endforeach
                  </span>
                </div>
                <div class="wcat-body">
                  <h3>{{ $c[0] }}</h3>
                  <p class="wcat-blurb">{{ $c[1] }}</p>
                  <ul class="wprods">
                    @foreach ($c[3] as $pk)
                    @php $pr = $wkProducts[$pk]; @endphp
                    <li class="wprod">
                      <div class="wprod-head"><span class="grade-code">{{ $pr[0] }}</span><div><h4>WACKER® {{ $pr[0] }}</h4><small>{{ $pr[1] }}@if ($pr[2]) · {{ $pr[2] }}@endif</small></div></div>
                      <p>{{ $pr[5] }}</p>
                      <dl class="wprod-dl">
                        <div><dt>Packaging</dt><dd>{{ $pr[3] }}</dd></div>
                        <div><dt>Colours</dt><dd>{{ $pr[4] }}</dd></div>
                      </dl>
                    </li>
                    @endforeach
                  </ul>
                  @php $wkNames = collect($c[3])->map(fn ($k) => 'WACKER '.$wkProducts[$k][0])->implode(', '); @endphp
                  <a class="grade-cta" href="https://wa.me/{{ config('radbest.wa') }}?text={{ rawurlencode("Hello RAD Best, I'd like a quote for ".$wkNames." (".$c[0].").\nQuantity:") }}" target="_blank" rel="noopener">Enquire about {{ $c[0] }} <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
              </li>
              @endforeach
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
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Bathrooms &amp; sanitary</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Glazing &amp; curtain walls</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Façades</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Expansion joints</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Commercial kitchens</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Aquariums</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Natural stone</li>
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
          <span class="frame"><img src="{{ asset('images/web/spot-1.jpg') }}" sizes="(min-width: 900px) 31vw, 50vw" width="900" height="900" alt="FSL recessed LED spotlight" loading="lazy" decoding="async" /></span>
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
