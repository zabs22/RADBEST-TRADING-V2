@extends('layouts.app')

@section('content')
      <section class="p-hero">
        <div class="wrap wrap--wide p-hero-grid">
          <div class="p-hero-copy">
            <x-breadcrumb current="Office Furniture" />
            <p class="eyebrow reveal">Business line 01 / 06</p>
            <h1 class="display display--long split">Complete Office Furniture <em>Solutions</em></h1>
            <p class="lead reveal" style="--d:200ms">Create a workplace that inspires productivity, reflects your brand and puts people first. We offer a comprehensive selection of office furniture, including ergonomic chairs, executive desks, workstations, storage systems, reception furniture and commercial seating. From individual office setups to complete corporate furnishing projects, we deliver functional, stylish and customized furniture solutions designed around your business needs and workspace requirements.</p>
            <div class="p-hero-chips reveal" style="--d:260ms"><a class="chip" href="#office">Office furniture</a><a class="chip" href="#commercial">Commercial furniture</a><a class="chip" href="#custom">Custom & Made-to-Measure</a></div>

          </div>
          <div class="p-stage" data-stage data-gallery data-rx="4" data-ry="-9">
            <div class="p-stage-scene" data-scene>
              <div class="p-stage-main" style="--ratio:16 / 10.5">
                <div class="frame"><img src="{{ asset('images/web/office-1.jpg') }}" srcset="{{ asset('images/web/office-1-800.jpg') }} 800w, {{ asset('images/web/office-1.jpg') }} 1600w" sizes="(min-width: 1000px) 46vw, 92vw" width="1600" height="900" alt="White executive desk with black visitor chairs in an open-plan office" fetchpriority="high" decoding="async" /></div>
              </div>
              <div class="p-thumbs" role="group" aria-label="Office Furniture photos">
                <button type="button" aria-pressed="true" data-src="{{ asset('images/web/office-1.jpg') }}" data-srcset="{{ asset('images/web/office-1-800.jpg') }} 800w, {{ asset('images/web/office-1.jpg') }} 1600w" data-alt="White executive desk with black visitor chairs in an open-plan office"><img src="{{ asset('images/web/office-1-800.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 1 of 3</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/office-3.jpg') }}" data-srcset="{{ asset('images/web/office-3-800.jpg') }} 800w, {{ asset('images/web/office-3.jpg') }} 1600w" data-alt="Two-tone executive desk with a side return in a bright office"><img src="{{ asset('images/web/office-3-800.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 2 of 3</span></button>
                <button type="button" aria-pressed="false" data-src="{{ asset('images/web/service-item-6.jpg') }}" data-srcset="{{ asset('images/web/service-item-6-800.jpg') }} 800w, {{ asset('images/web/service-item-6.jpg') }} 1600w" data-alt="Executive desk with cream visitor chairs and city views"><img src="{{ asset('images/web/service-item-6-800.jpg') }}" width="96" height="96" alt="" loading="lazy" decoding="async" /><span class="visually-hidden">Show photo 3 of 3</span></button>
              </div>
              <div class="p-stage-tag"><small>See it in person</small><strong>Garad Mall Showroom</strong></div>
            </div>
          </div>
        </div>
      </section>

      <nav class="subnav" aria-label="On this page">
        <div class="wrap wrap--wide">
          <ul><li><a href="#office">Office</a></li><li><a href="#commercial">Commercial</a></li><li><a href="#custom">Custom</a></li><li><a href="#applications">Where it's used</a></li><li><a href="#docs">Catalogues</a></li><li><a href="#process">How we work</a></li><li><a href="#more">Other lines</a></li></ul>
        </div>
      </nav>

      <section class="section">
        <div class="wrap">
          <div class="range-group" id="office">
            <div class="range-banner reveal"><div class="frame reveal-img" data-parallax><img src="{{ asset('images/web/office-2.jpg') }}" srcset="{{ asset('images/web/office-2-800.jpg') }} 800w, {{ asset('images/web/office-2.jpg') }} 1600w" sizes="(min-width: 1240px) 1240px, 100vw" width="1600" height="900" alt="L-shaped executive desk with walnut top beside floor-to-ceiling windows" loading="lazy" decoding="async" /></div></div>
            <div class="range-head">
              <div>
                <p class="eyebrow reveal">Office Furniture &middot; Office</p>
                <h2 class="h2 split" style="margin-top:12px">Office Furniture</h2>
              </div>
              <p class="lead reveal">Equip your workplace with thoughtfully selected furniture designed to enhance productivity, comfort and everyday efficiency. Explore our range of ergonomic office chairs, executive desks, workstations, meeting tables, filing cabinets and storage solutions, catering to the functional and aesthetic needs of modern offices, from individual workspaces to complete corporate environments.</p>
            </div>
            <div class="range-photos">
              <figure class="range-photo reveal" style="--d:0ms"><img src="{{ asset('images/web/resources-1-2-800.jpg') }}" srcset="{{ asset('images/web/resources-1-2-800.jpg') }} 800w, {{ asset('images/web/resources-1-2.jpg') }} 1024w" sizes="(min-width: 1240px) 400px, (min-width: 640px) 32vw, 92vw" width="1024" height="1536" alt="High-back executive leather chair at a desk" loading="lazy" decoding="async" /><figcaption>Executive Chairs</figcaption></figure>
              <figure class="range-photo reveal" style="--d:80ms"><img src="{{ asset('images/web/testimonials-2-800.jpg') }}" srcset="{{ asset('images/web/testimonials-2-800.jpg') }} 800w, {{ asset('images/web/testimonials-2.jpg') }} 1600w" sizes="(min-width: 1240px) 400px, (min-width: 640px) 32vw, 92vw" width="1600" height="900" alt="White workstation desk with a grey task chair" loading="lazy" decoding="async" /><figcaption>Workstations</figcaption></figure>
              <figure class="range-photo reveal" style="--d:160ms"><img src="{{ asset('images/web/resources-1-3-800.jpg') }}" srcset="{{ asset('images/web/resources-1-3-800.jpg') }} 800w, {{ asset('images/web/resources-1-3.jpg') }} 939w" sizes="(min-width: 1240px) 400px, (min-width: 640px) 32vw, 92vw" width="939" height="1676" alt="Cream leather visitor chair on a chrome cantilever frame" loading="lazy" decoding="async" /><figcaption>Visitor Chairs</figcaption></figure>
            </div>
            <ul class="items">
              <li class="item reveal" data-tilt="4" style="--d:0ms">
                <div class="item-top"><small>01</small><h3>Executive Office Chair</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Executive%20Office%20Chair%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Executive Office Chair on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Executive%20Office%20Chair%20(Office%20Furniture)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Executive%20Office%20Chair%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Executive Office Chair"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:70ms">
                <div class="item-top"><small>02</small><h3>Executive Desk</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Executive%20Desk%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Executive Desk on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Executive%20Desk%20(Office%20Furniture)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Executive%20Desk%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Executive Desk"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:140ms">
                <div class="item-top"><small>03</small><h3>Workstation Desk</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Workstation%20Desk%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Workstation Desk on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Workstation%20Desk%20(Office%20Furniture)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Workstation%20Desk%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Workstation Desk"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:0ms">
                <div class="item-top"><small>04</small><h3>Conference Table</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Conference%20Table%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Conference Table on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Conference%20Table%20(Office%20Furniture)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Conference%20Table%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Conference Table"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:70ms">
                <div class="item-top"><small>05</small><h3>Filing Cabinet</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Filing%20Cabinet%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Filing Cabinet on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Filing%20Cabinet%20(Office%20Furniture)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Filing%20Cabinet%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Filing Cabinet"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:140ms">
                <div class="item-top"><small>06</small><h3>Visitor Chair</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Visitor%20Chair%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Visitor Chair on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Visitor%20Chair%20(Office%20Furniture)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Visitor%20Chair%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Visitor Chair"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
            </ul>
          </div>
          <div class="range-group" id="commercial">
            <div class="range-banner reveal"><div class="frame reveal-img" data-parallax><img src="{{ asset('images/web/commercial-2.jpg') }}" srcset="{{ asset('images/web/commercial-2-800.jpg') }} 800w, {{ asset('images/web/commercial-2.jpg') }} 1600w" sizes="(min-width: 1240px) 1240px, 100vw" width="1600" height="900" alt="Black leather sofas and armchair around a timber coffee table" loading="lazy" decoding="async" /></div></div>
            <div class="range-head">
              <div>
                <p class="eyebrow reveal">Office Furniture &middot; Commercial</p>
                <h2 class="h2 split" style="margin-top:12px">Commercial Furniture</h2>
              </div>
              <p class="lead reveal">Create welcoming, functional and professionally designed spaces with durable furnishing solutions for high-traffic commercial environments. From reception areas and waiting lounges to conference rooms, hospitality venues, educational institutions and collaborative spaces, our selection combines contemporary design, durability and practicality to meet the demands of different business environments.</p>
            </div>
            <div class="range-photos">
              <figure class="range-photo reveal" style="--d:0ms"><img src="{{ asset('images/web/testimonials-1-800.jpg') }}" srcset="{{ asset('images/web/testimonials-1-800.jpg') }} 800w, {{ asset('images/web/testimonials-1.jpg') }} 941w" sizes="(min-width: 1240px) 400px, (min-width: 640px) 32vw, 92vw" width="941" height="1672" alt="White reception counter with lit shelving behind" loading="lazy" decoding="async" /><figcaption>Reception Desks</figcaption></figure>
              <figure class="range-photo reveal" style="--d:80ms"><img src="{{ asset('images/web/resources-1-1-800.jpg') }}" srcset="{{ asset('images/web/resources-1-1-800.jpg') }} 800w, {{ asset('images/web/resources-1-1.jpg') }} 1600w" sizes="(min-width: 1240px) 400px, (min-width: 640px) 32vw, 92vw" width="1600" height="900" alt="Pair of tan leather lounge armchairs with a side table" loading="lazy" decoding="async" /><figcaption>Lounge Seating</figcaption></figure>
              <figure class="range-photo reveal" style="--d:160ms"><img src="{{ asset('images/web/testimonials-3-800.jpg') }}" srcset="{{ asset('images/web/testimonials-3-800.jpg') }} 800w, {{ asset('images/web/testimonials-3.jpg') }} 1600w" sizes="(min-width: 1240px) 400px, (min-width: 640px) 32vw, 92vw" width="1600" height="907" alt="Conference table with black leather meeting chairs" loading="lazy" decoding="async" /><figcaption>Conference Rooms</figcaption></figure>
            </div>
            <ul class="items">
              <li class="item reveal" data-tilt="4" style="--d:0ms">
                <div class="item-top"><small>01</small><h3>Reception Desk</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Reception%20Desk%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Reception Desk on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Reception%20Desk%20(Office%20Furniture)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Reception%20Desk%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Reception Desk"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:70ms">
                <div class="item-top"><small>02</small><h3>Waiting Area Sofa</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Waiting%20Area%20Sofa%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Waiting Area Sofa on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Waiting%20Area%20Sofa%20(Office%20Furniture)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Waiting%20Area%20Sofa%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Waiting Area Sofa"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:140ms">
                <div class="item-top"><small>03</small><h3>Restaurant Table Set</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Restaurant%20Table%20Set%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Restaurant Table Set on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Restaurant%20Table%20Set%20(Office%20Furniture)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Restaurant%20Table%20Set%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Restaurant Table Set"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:0ms">
                <div class="item-top"><small>04</small><h3>Hotel Lounge Chair</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Hotel%20Lounge%20Chair%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Hotel Lounge Chair on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Hotel%20Lounge%20Chair%20(Office%20Furniture)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Hotel%20Lounge%20Chair%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Hotel Lounge Chair"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
            </ul>
          </div>
          <div class="range-group" id="custom">
            <div class="range-banner reveal"><div class="frame reveal-img" data-parallax><img src="{{ asset('images/web/custom-2.jpg') }}" srcset="{{ asset('images/web/custom-2-800.jpg') }} 800w, {{ asset('images/web/custom-2.jpg') }} 1600w" sizes="(min-width: 1240px) 1240px, 100vw" width="1600" height="901" alt="Made-to-measure executive desk and lit shelving wall" loading="lazy" decoding="async" /></div></div>
            <div class="range-head">
              <div>
                <p class="eyebrow reveal">Office Furniture &middot; Custom</p>
                <h2 class="h2 split" style="margin-top:12px">Custom & Made-to-Measure</h2>
              </div>
              <p class="lead reveal">Bring your workspace vision to life with bespoke furnishing solutions tailored to your specific requirements. Whether you have unique spatial dimensions, a distinctive design concept or specific functional needs, we work with you to develop furniture that fits your space, complements your brand identity and delivers the right balance of design, quality and functionality.</p>
            </div>
            <div class="range-photos">
              <figure class="range-photo reveal" style="--d:0ms"><img src="{{ asset('images/web/commercial-1-800.jpg') }}" srcset="{{ asset('images/web/commercial-1-800.jpg') }} 800w, {{ asset('images/web/commercial-1.jpg') }} 1600w" sizes="(min-width: 1240px) 400px, (min-width: 640px) 32vw, 92vw" width="1600" height="905" alt="Built-in shelving wall with integrated lighting" loading="lazy" decoding="async" /><figcaption>Made-to-Measure Shelving</figcaption></figure>
              <figure class="range-photo reveal" style="--d:80ms"><img src="{{ asset('images/web/section-benefit-800.jpg') }}" srcset="{{ asset('images/web/section-benefit-800.jpg') }} 800w, {{ asset('images/web/section-benefit.jpg') }} 1081w" sizes="(min-width: 1240px) 400px, (min-width: 640px) 32vw, 92vw" width="1081" height="1396" alt="Executive office fitted with a desk, chairs and built-in cabinetry" loading="lazy" decoding="async" /><figcaption>Complete Office Fit-Outs</figcaption></figure>
              <figure class="range-photo reveal" style="--d:160ms"><img src="{{ asset('images/web/resources-1-4-800.jpg') }}" srcset="{{ asset('images/web/resources-1-4-800.jpg') }} 800w, {{ asset('images/web/resources-1-4.jpg') }} 1122w" sizes="(min-width: 1240px) 400px, (min-width: 640px) 32vw, 92vw" width="1122" height="1402" alt="Sculpted leather lounge chair" loading="lazy" decoding="async" /><figcaption>Bespoke Seating</figcaption></figure>
            </div>
            <ul class="items">
              <li class="item reveal" data-tilt="4" style="--d:0ms">
                <div class="item-top"><small>01</small><h3>Custom Office Fit-Out</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Custom%20Office%20Fit-Out%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Custom Office Fit-Out on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Custom%20Office%20Fit-Out%20(Office%20Furniture)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Custom%20Office%20Fit-Out%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Custom Office Fit-Out"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:70ms">
                <div class="item-top"><small>02</small><h3>Made-to-Measure Shelving</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Made-to-Measure%20Shelving%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Made-to-Measure Shelving on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Made-to-Measure%20Shelving%20(Office%20Furniture)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Made-to-Measure%20Shelving%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Made-to-Measure Shelving"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
                </div>
              </li>
              <li class="item reveal" data-tilt="4" style="--d:140ms">
                <div class="item-top"><small>03</small><h3>Bespoke Sofa</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quote%20for%3A%20Bespoke%20Sofa%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" target="_blank" rel="noopener" aria-label="Enquire about Bespoke Sofa on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>Enquire</a>
                  <a href="mailto:{{ config('radbest.email') }}?subject=Quote%20request%3A%20Bespoke%20Sofa%20(Office%20Furniture)&body=Hello%20RAD%20Best%2C%0A%0AI'd%20like%20a%20quote%20for%3A%20Bespoke%20Sofa%20(Office%20Furniture).%0AQuantity%3A%0ADelivery%20location%3A" aria-label="Email about Bespoke Sofa"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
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
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Corporate offices</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Banks</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Hotels</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Schools</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Developers & contractors</li>
                <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Waiting areas</li>
              </ul>
            </div>
            <div class="docs-card reveal" id="docs">
              <svg class="i i--lg" aria-hidden="true"><use href="#i-file"/></svg>
              <h3 class="h3">Catalogues &amp; Datasheets</h3>
              <p class="muted">Ask for the current catalogue, specifications and datasheets for any item in the office furniture range. We will send them on WhatsApp or by email.</p>
              <div class="form-actions">
                <a class="btn btn--primary" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20please%20send%20me%20the%20office%20furniture%20catalogue%20and%20datasheets." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg> Request on WhatsApp</a>
                <a class="btn btn--outline" href="mailto:{{ config('radbest.email') }}?subject=Catalogue%20request%3A%20Office%20Furniture&body=Hello%20RAD%20Best%2C%0A%0APlease%20send%20me%20the%20current%20office%20furniture%20catalogue%20and%20datasheets.%0A%0AThank%20you."><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg> By email</a>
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
            <li class="reveal" style="--d:0ms"><a class="line-tile" href="{{ route('fsl-lighting') }}" data-tilt="7">
          <span class="frame"><img src="{{ asset('images/web/fsl-track-1.jpg') }}" srcset="{{ asset('images/web/fsl-track-1-800.jpg') }} 800w, {{ asset('images/web/fsl-track-1.jpg') }} 1280w" sizes="(min-width: 900px) 31vw, 50vw" width="1280" height="1280" alt="Black adjustable LED track spotlights on a ceiling rail" loading="lazy" decoding="async" /></span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">02 / 06</span>
            <span class="tile-name">FSL Lighting</span>
            <span class="tile-desc">Exclusive FSL importer: indoor, commercial, outdoor and smart lighting.</span>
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

      <x-cta-band line="Office Furniture" wa-text="Hello RAD Best, I'd like a quote for office furniture." subject="Enquiry: Office Furniture">Planning a Fit-Out? <em>Let's Talk.</em></x-cta-band>
@endsection
