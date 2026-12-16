@props(['line', 'waText', 'subject'])
      <section class="section section--tight">
        <div class="wrap">
          <div class="cta-band on-dark reveal" data-spotlight>
            <div style="display:grid;gap:var(--space-4)">
              <p class="eyebrow">Talk to our team</p>
              <h2 class="h2">{{ $slot }}</h2>
              <div class="cta-band-foot"><span>We aim to reply within one business day.</span><span class="cta-phones"><a href="tel:{{ config('radbest.phone_tel') }}">{{ config('radbest.phone_display') }}</a> · <a href="tel:{{ config('radbest.phone2_tel') }}">{{ config('radbest.phone2_display') }}</a></span><a class="link-arrow" href="{{ route('request-quote') }}?line={!! \App\Support\Url::component($line) !!}">Contact us <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></div>
            </div>
            <div><x-channels :wa-text="$waText" :subject="$subject" /></div>
          </div>
        </div>
      </section>
