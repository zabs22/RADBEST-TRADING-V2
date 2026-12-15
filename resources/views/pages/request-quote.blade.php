@extends('layouts.app')

@section('content')
      <section class="q-hero">
        <div class="wrap">
          <nav aria-label="Breadcrumb">
            <ol class="crumbs">
              <li><a href="{{ route('home') }}">Home</a></li>
              <li><span aria-current="page">Contact us</span></li>
            </ol>
          </nav>
          <p class="eyebrow reveal">Contact us</p>
          <h1 class="display split">Tell Us About Your <em>Project.</em></h1>
          <p class="lead reveal" style="--d:200ms">Share a few details about your space and we will come back with recommendations and one quotation across furniture, lighting, carpet tiles, blinds and sealant.</p>
        </div>
      </section>

      <section class="q-section">
        <div class="wrap q-grid">
          <div class="q-main reveal">
            <form class="quote-form" id="quote-form" action="mailto:{{ config('radbest.email') }}" data-email="{{ config('radbest.email') }}" method="post" enctype="text/plain" novalidate>
              <div class="field-row">
                <div class="field"><label for="q-name">Your name <span class="req" aria-hidden="true">*</span></label><input id="q-name" name="name" autocomplete="name" required aria-describedby="q-name-error" /><span class="field-error" id="q-name-error" hidden>Please enter your name.</span></div>
                <div class="field"><label for="q-company">Company</label><input id="q-company" name="company" autocomplete="organization" /></div>
              </div>
              <div class="field-row">
                <div class="field"><label for="q-phone">Phone number <span class="req" aria-hidden="true">*</span></label><input id="q-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required aria-describedby="q-phone-error" /><span class="field-error" id="q-phone-error" hidden>Please enter a phone number.</span></div>
                <div class="field"><label for="q-email">Email</label><input id="q-email" name="email" type="email" autocomplete="email" aria-describedby="q-email-error" /><span class="field-error" id="q-email-error" hidden>Please check the email address.</span></div>
              </div>
              <div class="field"><label for="q-line">Business line</label>
                <select id="q-line" name="line">
                  <option value="">Choose a business line</option>
                  <option value="Office Furniture">Office Furniture</option>
                  <option value="FSL Lighting">FSL Lighting</option>
                  <option value="Window Blinds">Window Blinds</option>
                  <option value="Carpet Tiles">Carpet Tiles</option>
                  <option value="WACKER Sealant">WACKER Sealant</option>
                  <option value="Façade Systems">Façade Systems</option>
                  <option value="Several lines / complete fit-out">Several lines / complete fit-out</option>
                </select>
              </div>
              <div class="field"><label for="q-message">Your project <span class="req" aria-hidden="true">*</span></label><textarea id="q-message" name="message" rows="5" placeholder="Tell us about the space, quantities and timeline." required aria-describedby="q-message-error"></textarea><span class="field-error" id="q-message-error" hidden>Please tell us a little about the project.</span></div>
              <div class="form-foot">
                <p>Fields marked * are required. Your request opens in WhatsApp or your email app, ready to send.</p>
                <div class="form-actions">
                  <button class="btn btn--primary" type="submit"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg> Send via WhatsApp</button>
                  <button class="btn btn--outline" type="button" data-send-email><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg> Send by email</button>
                </div>
              </div>
              <p class="form-status" role="status"></p>
            </form>
          </div>
          <aside class="q-aside" aria-label="Other ways to reach us">
            <div class="q-card reveal">
              <h2 class="h4">What Happens Next</h2>
              <ol class="q-steps">
                <li><strong>We Review Your Request</strong><span>A member of our sales team reads your brief and calls or messages if anything needs clarifying.</span></li>
                <li><strong>Recommendation and Quotation</strong><span>We recommend suitable products across our six lines and send one clear quotation.</span></li>
                <li><strong>Confirm, Deliver and Install</strong><span>Once approved, we agree lead times, delivery and installation for your site.</span></li>
              </ol>
              <p class="response-note">We aim to reply within one business day.</p>
            </div>
            <div class="q-card reveal" style="--d:100ms">
              <h2 class="h4">Prefer to Talk?</h2>
              <div class="channel-cards">
                <a class="channel-card" href="tel:{{ config('radbest.phone_tel') }}"><svg class="i" aria-hidden="true"><use href="#i-phone"/></svg><small>Call</small><strong>{{ config('radbest.phone_display') }}</strong></a>
                <a class="channel-card" href="tel:{{ config('radbest.phone2_tel') }}"><svg class="i" aria-hidden="true"><use href="#i-phone"/></svg><small>Call (secondary)</small><strong>{{ config('radbest.phone2_display') }}</strong></a>
                <a class="channel-card" href="https://wa.me/{{ config('radbest.wa') }}?text=Hello%20RAD%20Best%2C%20I'd%20like%20a%20quotation." target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg><small>WhatsApp</small><strong>Chat with sales</strong></a>
                <a class="channel-card" href="{{ config('radbest.telegram') }}" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-telegram"/></svg><small>Telegram</small><strong>Message us</strong></a>
                <a class="channel-card" href="mailto:{{ config('radbest.email') }}?subject=Enquiry%20from%20the%20website"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg><small>Email</small><strong>Send an email</strong></a>
              </div>
            </div>
            <div class="q-card q-card--deep on-dark reveal" style="--d:200ms">
              <svg class="i" aria-hidden="true"><use href="#i-store"/></svg>
              <div>
                <h2 class="h4">Visit the Showroom</h2>
                <p>{{ config('radbest.address') }}</p>
              </div>
              <a class="link-arrow" href="{{ config('radbest.map_link') }}" target="_blank" rel="noopener">Get directions <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
            </div>
          </aside>
        </div>
      </section>
@endsection
