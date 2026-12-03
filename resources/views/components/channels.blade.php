@props(['waText', 'subject'])
<div class="channels" role="group" aria-label="Contact RAD Best">
  <a href="tel:{{ config('radbest.phone_tel') }}"><svg class="i" aria-hidden="true"><use href="#i-phone"/></svg><span>Call</span></a>
  <a class="is-primary" href="{!! \App\Support\Url::whatsapp($waText) !!}" target="_blank" rel="noopener"><svg class="i i--fill" aria-hidden="true"><use href="#i-whatsapp"/></svg><span>WhatsApp</span></a>
  <a href="{{ config('radbest.telegram') }}" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-telegram"/></svg><span>Telegram</span></a>
  <a href="{!! \App\Support\Url::mailto($subject) !!}"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg><span>Email</span></a>
</div>
