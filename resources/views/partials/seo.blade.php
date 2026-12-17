@php
  use App\Support\Seo;
  $seoKey = $key ?? 'home';
  $noindex = ! empty($page['noindex']);
  $canonical = $noindex ? null : Seo::canonical($seoKey);
  $img = $noindex ? null : Seo::image($seoKey);
@endphp
    <title>{{ $page['title'] }}</title>
    <meta name="description" content="{{ $page['description'] }}" />
@if ($noindex)
    <meta name="robots" content="noindex, follow" />
@else
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1" />
    <link rel="canonical" href="{{ $canonical }}" />
    <link rel="alternate" hreflang="{{ config('seo.language') }}" href="{{ $canonical }}" />
    <link rel="alternate" hreflang="x-default" href="{{ $canonical }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ config('seo.site_name') }}" />
    <meta property="og:locale" content="{{ config('seo.locale') }}" />
    <meta property="og:title" content="{{ $page['title'] }}" />
    <meta property="og:description" content="{{ $page['description'] }}" />
    <meta property="og:url" content="{{ $canonical }}" />
    <meta property="og:image" content="{{ $img['url'] }}" />
    <meta property="og:image:alt" content="{{ $img['alt'] }}" />
@if ($img['width'] && $img['height'])
    <meta property="og:image:width" content="{{ $img['width'] }}" />
    <meta property="og:image:height" content="{{ $img['height'] }}" />
@endif
    <meta name="twitter:card" content="{{ $img['card'] }}" />
@if (config('seo.twitter_site'))
    <meta name="twitter:site" content="{{ config('seo.twitter_site') }}" />
@endif
    <meta name="twitter:title" content="{{ $page['title'] }}" />
    <meta name="twitter:description" content="{{ $page['description'] }}" />
    <meta name="twitter:image" content="{{ $img['url'] }}" />
    <meta name="twitter:image:alt" content="{{ $img['alt'] }}" />
    <script type="application/ld+json">{!! json_encode(Seo::graph($seoKey, $page), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endif
