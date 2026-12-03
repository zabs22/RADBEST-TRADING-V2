<meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $page['title'] }}</title>
    <meta name="description" content="{{ $page['description'] }}" />
    <link rel="canonical" href="{{ config('radbest.site') }}{{ $page['canonical'] }}" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ $page['title'] }}" />
    <meta property="og:description" content="{{ $page['description'] }}" />
    <meta property="og:url" content="{{ config('radbest.site') }}{{ $page['canonical'] }}" />
    <meta name="theme-color" content="#16191b" />
    <script>document.documentElement.classList.add("js");</script>
    <script>window.RADBEST = { routes: @json(\App\Support\Url::routeMap()) };</script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" />
@foreach (config('assets.css') as $file => $onPages)
@if ($onPages === '*' || in_array($key, (array) $onPages, true))
    <link rel="stylesheet" href="{{ asset($file) }}" />
@endif
@endforeach
@isset($page['preload'])
    <link rel="preload" as="image" href="{{ asset($page['preload']['href']) }}"{!! ! empty($page['preload']['srcset']) ? ' imagesrcset="'.e(\App\Support\Url::srcset($page['preload']['srcset'])).'"' : '' !!}{!! ! empty($page['preload']['sizes']) ? ' imagesizes="'.e($page['preload']['sizes']).'"' : '' !!} />
@endisset
    <link rel="icon" href="{{ asset('images/logo/favicon.png') }}" />
@foreach (config('assets.js') as $file => $onPages)
@if ($onPages === '*' || in_array($key, (array) $onPages, true))
    <script src="{{ asset($file) }}" defer></script>
@endif
@endforeach
