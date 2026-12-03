@php
    $waUrl = \App\Support\Url::whatsapp($page['wa_text']);
    $mailUrl = \App\Support\Url::mailto($page['mail_subject']);
@endphp
    <div class="float-dock" role="group" aria-label="Contact RAD Best">
      <button class="fd-btn fd-top" type="button" data-to-top aria-label="Back to top"><svg class="i" aria-hidden="true"><use href="#i-arrow-up"/></svg><span class="fd-tip" aria-hidden="true">Back to top</span></button>
      <a class="fd-btn fd-mail" href="{!! \App\Support\Url::mailto('Enquiry from the website') !!}" aria-label="Email RAD Best"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg><span class="fd-tip" aria-hidden="true">Email us</span></a>
      <a class="fd-btn fd-call" href="tel:{{ config('radbest.phone_tel') }}" aria-label="Call RAD Best on {{ config('radbest.phone_display') }}"><svg class="i" aria-hidden="true"><use href="#i-phone"/></svg><span class="fd-tip" aria-hidden="true">Call {{ config('radbest.phone_display') }}</span></a>
      <a class="fd-btn fd-tg" href="{{ config('radbest.telegram') }}" target="_blank" rel="noopener" aria-label="Message RAD Best on Telegram"><svg class="i" aria-hidden="true"><use href="#i-telegram"/></svg><span class="fd-tip" aria-hidden="true">Telegram</span></a>
      <a class="fd-btn fd-wa" href="{!! $waUrl !!}" target="_blank" rel="noopener" aria-label="Chat with RAD Best on WhatsApp"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg><span class="fd-tip" aria-hidden="true">Chat on WhatsApp</span></a>
    </div>
    <nav class="mobile-bar" aria-label="Contact RAD Best">
      <a href="tel:{{ config('radbest.phone_tel') }}"><svg class="i" aria-hidden="true"><use href="#i-phone"/></svg>Call</a>
      <a class="is-primary" href="{!! $waUrl !!}" target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg>WhatsApp</a>
      <a href="{{ config('radbest.telegram') }}" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-telegram"/></svg>Telegram</a>
      <a href="{!! $mailUrl !!}"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg>Email</a>
    </nav>
