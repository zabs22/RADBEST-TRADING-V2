<!doctype html>
<html lang="en" data-wa="{{ config('radbest.wa') }}" data-email="{{ config('radbest.email') }}">
  <head>
    @include('partials.head')
  </head>
  <body data-page="{{ $page['body'] }}">
    <a class="skip-link" href="#main">Skip to content</a>
    @include('partials.sprite')
    @include('partials.header')

    <main id="main"@if (! empty($page['main_class'])) class="{{ $page['main_class'] }}"@endif>
@yield('content')
    </main>

    @include('partials.footer')

    @include('partials.drawer')
    @include('partials.contact-dock')
  </body>
</html>
