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
                <div class="frame"><img src="{{ asset('images/web/spot-1.jpg') }}" width="900" height="900" alt="Recessed white LED spotlight with adjustable gimbal" fetchpriority="high" decoding="async" /></div>
              </div>
              <div class="p-thumbs" role="group" aria-label="FSL Lighting photos">
                <button type="button" aria-pressed="true" data-src="{{ asset('images/web/spot-1.jpg') }}" data-srcset="" data-alt="Recessed white LED spotlight with adjustable gimbal"><img src="{{ asset('images/web/spot-1.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 1 of 6</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/track-1.jpg') }}" data-srcset="" data-alt="Black LED track light on a rail adapter"><img src="{{ asset('images/web/track-1.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 2 of 6</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/flood-1.jpg') }}" data-srcset="" data-alt="FSL 10W IP66 LED floodlight"><img src="{{ asset('images/web/flood-1.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 3 of 6</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/panel-3.jpg') }}" data-srcset="" data-alt="Square surface-mounted LED panel light"><img src="{{ asset('images/web/panel-3.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 4 of 6</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/linear-1.jpg') }}" data-srcset="" data-alt="Linear LED light with ribbed lens and black body"><img src="{{ asset('images/web/linear-1.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 5 of 6</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/exit-2.jpg') }}" data-srcset="" data-alt="Illuminated EXIT sign with running figure and arrow"><img src="{{ asset('images/web/exit-2.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 6 of 6</span></button></div>
              <div class="p-stage-tag fsl-tag"><small>Exclusive importer</small><strong>FSL Lighting</strong></div>
            </div>
          </div>
        </div>
      </section>

      <nav class="subnav" aria-label="On this page">
        <div class="wrap wrap--wide">
          <ul><li><a href="#about">About FSL</a></li><li><a href="#lines">Product lines</a></li><li><a href="#types">Light types</a></li><li><a href="#kelvin">Colour temperature</a></li><li><a href="#process">How we work</a></li><li><a href="#more">Other lines</a></li></ul>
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

      @php
        $fslTypes = [
          ['id' => 'spot', 'name' => 'Spot Light', 'img' => 'spot-1.jpg', 'alt' => 'Recessed white LED spotlight with adjustable gimbal and COB reflector', 'gallery' => [['spot-1.jpg', 'Recessed white LED spotlight with adjustable gimbal and COB reflector'], ['spot-2.jpg', 'Round white LED spotlight seen from the front with orange mounting clips'], ['spot-3.jpg', 'Slim white LED spotlight from behind showing spring mounting clips'], ['spot-4.jpg', 'Deep-set anti-glare LED spotlight with black reflector'], ['spot-5.jpg', 'Pair of dark anti-glare LED spotlights, front and rear view']], 'desc' => 'Recessed, directional downlights that put light exactly where you need it: displays, feature walls, hotels, shops and homes.', 'tags' => ['Recessed', 'Tiltable head', 'Warm to cool white']],
          ['id' => 'panel', 'name' => 'Panel Light', 'img' => 'panel-3.jpg', 'alt' => 'Square surface-mounted white LED panel light', 'gallery' => [['panel-3.jpg', 'Square surface-mounted white LED panel light'], ['panel-2.jpg', 'Slim rectangular recessed LED panel light'], ['panel-1.jpg', 'Front of a 600 by 600 white LED panel with even diffused light'], ['panel-4.jpg', 'Back of a square LED panel showing driver box and mounting screws'], ['panel-5.jpg', 'Close-up of a panel corner showing the aluminium frame and screws']], 'desc' => 'Slim, even and glare-free panels for offices, classrooms, clinics and corridors, in recessed or surface-mounted formats.', 'tags' => ['Recessed / surface', 'Square & rectangular', 'Office-ready']],
          ['id' => 'linear', 'name' => 'Linear Light', 'img' => 'linear-1.jpg', 'alt' => 'Linear LED light with ribbed prismatic lens and black aluminium body', 'gallery' => [['linear-1.jpg', 'Linear LED light with ribbed prismatic lens and black aluminium body'], ['linear-3.jpg', 'Suspended linear light hanging from a steel cable, lens visible from below'], ['linear-2.jpg', 'Black aluminium linear light housing with end-cap screws'], ['linear-4.jpg', 'Linear light hanger bracket and steel suspension cable'], ['linear-5.jpg', 'Close-up of a linear light cable grip fixed to the black housing'], ['linear-6.jpg', 'Magnetic-rail linear light with diffused lens and rotating connector end'], ['linear-7.jpg', 'Linear light with opal diffuser and rotating three-pin connector, rendered view'], ['linear-8.jpg', 'Black linear light with opal diffuser and end connector']], 'desc' => 'Continuous lines of light for open-plan offices, retail aisles, corridors and modern interiors, suspended, surface-mounted or recessed.', 'tags' => ['Suspended', 'Surface', 'Continuous runs']],
          ['id' => 'profiles', 'name' => 'Aluminium Profiles', 'img' => 'profile-2.jpg', 'alt' => 'Flat aluminium LED strip profile with frosted diffuser cover', 'gallery' => [['profile-2.jpg', 'Flat aluminium LED strip profile with frosted diffuser cover'], ['profile-1.jpg', 'Slim aluminium channel with curved diffuser, end view showing the strip bed'], ['profile-3.jpg', 'Deep recessed aluminium LED profile with flanged edge and diffuser']], 'desc' => 'Aluminium channels with diffusers for LED strips: clean cove, shelf, cabinet and ceiling lines that also keep the LEDs cool.', 'tags' => ['LED strip channel', 'Diffuser included', 'Cuts to length']],
          ['id' => 'track', 'name' => 'Track Lights', 'img' => 'track-2.jpg', 'alt' => 'White LED track light with COB reflector on a track adapter', 'gallery' => [['track-2.jpg', 'White LED track light with COB reflector on a track adapter'], ['track-1.jpg', 'Black LED track light with COB reflector on a track adapter']], 'desc' => 'Movable spots on a ceiling track. Slide, rotate and re-aim as displays change, ideal for shops, galleries, showrooms and restaurants.', 'tags' => ['Rail mounted', 'Re-aimable', 'Retail favourite']],
          ['id' => 'flood', 'name' => 'Flood Light', 'img' => 'flood-1.jpg', 'alt' => 'FSL 10W IP66 LED floodlight with adjustable bracket', 'gallery' => [['flood-1.jpg', 'FSL 10W IP66 LED floodlight with adjustable bracket'], ['flood-2.jpg', 'Slim black LED floodlight with SMD LED array'], ['flood-3.jpg', 'Black LED floodlight with 28-LED array and mounting bracket'], ['flood-4.jpg', 'RGB colour-changing LED floodlight with remote control'], ['fsl-type-flood.jpg', 'FSL 30W IP65 LED floodlight'], ['flood-5.jpg', 'High-power three-module LED stadium floodlight, front view'], ['flood-6.jpg', 'Back of a three-module stadium floodlight showing heat sinks, drivers and junction box'], ['flood-7.jpg', 'Range of modular stadium floodlights from one to five modules']], 'desc' => 'Weatherproof floodlights for façades, signage, compounds, car parks and sports grounds, from slim 10W units and RGB colour-changing models to modular high-power stadium lights.', 'tags' => ['IP65 / IP66 outdoor', '10W and up', 'RGB & stadium']],
          ['id' => 'exit', 'name' => 'Exit Lights with Directional Arrows', 'img' => 'exit-1.jpg', 'alt' => 'Green EXIT sign with left and right directional arrows', 'gallery' => [['exit-1.jpg', 'Green EXIT sign with left and right directional arrows'], ['exit-2.jpg', 'EXIT sign with running figure and right arrow'], ['exit-3.jpg', 'Green EXIT sign without arrows'], ['exit-4.jpg', 'Green floor indicator sign showing 1F']], 'desc' => 'Illuminated EXIT signs with left, right or both-way arrows that mark escape routes in offices, malls, hotels, schools and stairwells.', 'tags' => ['Directional arrows', 'Running-man signs', 'Floor indicators']],
          ['id' => 'emergency', 'name' => 'Emergency Lights', 'img' => 'emergency-2.jpg', 'alt' => 'Twin-head emergency light with automatic test panel', 'gallery' => [['emergency-2.jpg', 'Twin-head emergency light with automatic test panel'], ['emergency-3.jpg', 'Compact twin-head LED emergency light'], ['emergency-4.jpg', 'Surface-mounted emergency bulkhead light with ribbed diffuser'], ['emergency-1.jpg', 'Blade-style emergency exit sign with running figure and arrow']], 'desc' => 'Battery-backed lights that switch on automatically when mains power fails, keeping corridors, stairs and plant rooms safely lit.', 'tags' => ['Battery backup', 'Auto switch-on', 'Twin-head & bulkhead']],
          ['id' => 'magnetic', 'name' => 'Magnetic Lights', 'img' => 'magnetic-1.jpg', 'alt' => 'Black magnetic linear light with opal diffuser', 'gallery' => [['magnetic-1.jpg', 'Black magnetic linear light with opal diffuser'], ['magnetic-2.jpg', 'Slim oval magnetic light with opal diffuser'], ['magnetic-3.jpg', 'Clip-on magnetic light head with diffuser'], ['magnetic-4.jpg', 'Magnetic surface light with six spot lenses'], ['magnetic-5.jpg', 'Clip-on magnetic light head with six spot lenses'], ['magnetic-6.jpg', 'Magnetic grille light with twelve recessed lenses'], ['magnetic-7.jpg', 'Angled magnetic linear spot light with twelve lenses'], ['magnetic-8.jpg', 'Magnetic track spot with swivel head'], ['magnetic-9.jpg', 'Black magnetic spotlight with adjustable cylinder head'], ['magnetic-10.jpg', 'Magnetic pendant light on a rail clip'], ['magnetic-11.jpg', 'Black magnetic rail profile'], ['magnetic-12.jpg', 'White magnetic rail profile'], ['magnetic-13.jpg', 'Recessed magnetic rail profile'], ['magnetic-14.jpg', 'Straight magnetic rail connector'], ['magnetic-15.jpg', 'L-shaped magnetic rail connector'], ['magnetic-16.jpg', 'T-shaped magnetic rail connector'], ['magnetic-17.jpg', 'Curved magnetic rail connector'], ['magnetic-18.jpg', 'Vertical corner magnetic rail connector'], ['magnetic-19.jpg', 'L connector for recessed rail with dimensions'], ['magnetic-20.jpg', 'Recessed rail junction connector with dimensions'], ['magnetic-21.jpg', 'Recessed T connector for magnetic rail'], ['magnetic-22.jpg', 'Flexible magnetic rail connector'], ['magnetic-23.jpg', 'Magnetic rail end caps'], ['magnetic-24.jpg', 'Rail mounting plates'], ['magnetic-25.jpg', 'Magnetic rail power feed unit']], 'desc' => 'Slim magnetic-rail systems where spots and lights snap on anywhere along the track. Sleek, modern and easy to rearrange.', 'tags' => ['Magnetic rail', 'Snap-on heads', 'Rails & connectors']],
        ];
      @endphp
      <section class="section" id="types">
        <div class="wrap">
          <div class="range-head">
            <div>
              <p class="eyebrow reveal">Browse by type</p>
              <h2 class="h2 split" style="margin-top:12px">FSL Lighting <em>by Category</em></h2>
            </div>
            <p class="lead reveal">Nine families of fittings, from recessed spots to emergency and exit lighting. Tell us the space and quantity and we'll match the right fitting, wattage and colour temperature.</p>
          </div>
          <div class="fsl-typebar reveal" role="group" aria-label="Jump to a lighting type">
            @foreach ($fslTypes as $t)
              <a class="chip" href="#type-{{ $t['id'] }}">{{ $t['name'] }}</a>
            @endforeach
          </div>
          <ul class="fsl-range fsl-types">
            @foreach ($fslTypes as $n => $t)
              @php $q = rawurlencode('FSL ' . $t['name']); @endphp
              <li class="fsl-card reveal" id="type-{{ $t['id'] }}" style="--d:{{ ($n % 3) * 80 }}ms">
                <figure class="fsl-card-media {{ !empty($t['art']) ? 'is-art' : '' }} {{ !empty($t['gallery']) ? 'has-thumbs' : '' }}" @if (!empty($t['gallery'])) data-fgal @endif><img src="{{ asset('images/web/' . $t['img']) }}" width="600" height="600" alt="{{ $t['alt'] }}" loading="lazy" decoding="async" /><span class="fsl-card-num">{{ str_pad($n + 1, 2, '0', STR_PAD_LEFT) }}</span>
                  @if (!empty($t['gallery']))
                    <button type="button" class="fsl-nav fsl-nav--prev" aria-label="Previous photo"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></button>
                    <button type="button" class="fsl-nav fsl-nav--next" aria-label="Next photo"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></button>
                    <span class="fsl-count" aria-live="polite">1 / {{ count($t['gallery']) }}</span>
                    <span class="fsl-thumbs" role="group" aria-label="{{ $t['name'] }} photos">
                      @foreach ($t['gallery'] as $gi => $g)
                        <button type="button" aria-pressed="{{ $gi === 0 ? 'true' : 'false' }}" data-src="{{ asset('images/web/' . $g[0]) }}" data-alt="{{ $g[1] }}"><img src="{{ asset('images/web/' . $g[0]) }}" width="56" height="56" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo {{ $gi + 1 }} of {{ count($t['gallery']) }}</span></button>
                      @endforeach
                    </span>
                  @endif
                </figure>
                <div class="fsl-card-body">
                  <h3>{{ $t['name'] }}</h3>
                  <p>{{ $t['desc'] }}</p>
                  <ul class="fsl-specs">@foreach ($t['tags'] as $tag)<li>{{ $tag }}</li>@endforeach</ul>
                  <div class="item-actions">
                    <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20{{ $q }}.%0AWattage%3A%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about {{ $t['name'] }} on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>WhatsApp</a>
                    <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20{{ $q }}" aria-label="Email about {{ $t['name'] }}"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                  </div>
                </div>
              </li>
            @endforeach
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
          <span class="frame"><img src="{{ asset('images/web/wk-lineup.jpg') }}" sizes="(min-width: 900px) 19vw, 50vw" width="1000" height="1290" alt="WACKER silicone sealant cartridges" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">05 / 06</span>
            <span class="tile-name">WACKER Sealant</span>
            <span class="tile-desc">Official WACKER® distributor: GP, GP+, WN, façade and structural glazing grades.</span>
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
