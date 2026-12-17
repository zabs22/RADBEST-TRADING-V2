<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

/**
 * Builds everything search engines read from a page: the canonical URL, Open Graph / Twitter
 * image data and the schema.org JSON-LD graph. Used by partials/seo.blade.php and the sitemap.
 */
class Seo
{
    public static function base(): string
    {
        return rtrim(config('seo.base_url'), '/');
    }

    /** Clean absolute URL of a named route on the canonical host ("" path for the homepage keeps the trailing "/"). */
    public static function canonical(string $key): string
    {
        $path = Route::has($key) ? parse_url(route($key), PHP_URL_PATH) : '/';

        return self::base().($path ?: '/');
    }

    /** Absolute canonical-host URL for a file in /public. */
    public static function asset(string $path): string
    {
        return self::base().'/'.ltrim($path, '/');
    }

    /** @return array{url:string,alt:string,width:?int,height:?int,card:string} */
    public static function image(string $key): array
    {
        $cfg = config("seo.pages.$key", []);
        $file = $cfg['image'] ?? config('seo.default_image');
        $alt = $cfg['image_alt'] ?? config('seo.default_image_alt');
        [$w, $h] = Cache::store('file')->remember('seo.imgsize.'.md5($file.@filemtime(public_path($file))), 86400, function () use ($file) {
            $info = @getimagesize(public_path($file));

            return $info ? [$info[0], $info[1]] : [null, null];
        });

        return [
            'url' => self::asset($file),
            'alt' => $alt,
            'width' => $w,
            'height' => $h,
            // wide images get the large Twitter card, squares and portraits the compact one
            'card' => ($w && $h && $w / $h >= 1.4) ? 'summary_large_image' : 'summary',
        ];
    }

    /** Phone numbers in international format from config/radbest.php */
    private static function phones(): array
    {
        return array_values(array_filter([config('radbest.phone_tel'), config('radbest.phone2_tel')]));
    }

    public static function organization(): array
    {
        $o = config('seo.organization');
        $base = self::base();

        return array_filter([
            '@type' => ['Organization', 'LocalBusiness'],
            '@id' => $base.'/#organization',
            'name' => $o['name'],
            'url' => $base.'/',
            'description' => $o['description'],
            'logo' => ['@type' => 'ImageObject', 'url' => self::asset(config('seo.logo'))],
            'image' => self::asset(config('seo.default_image')),
            'email' => config('radbest.email'),
            'telephone' => self::phones()[0] ?? null,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $o['street'],
                'addressLocality' => $o['locality'],
                'addressCountry' => $o['country'],
            ],
            'hasMap' => config('radbest.map_link'),
            'areaServed' => ['@type' => 'Country', 'name' => $o['area_served']],
            'contactPoint' => array_map(fn ($tel) => [
                '@type' => 'ContactPoint',
                'telephone' => $tel,
                'email' => config('radbest.email'),
                'contactType' => 'sales',
                'areaServed' => $o['country'],
                'availableLanguage' => ['English'],
            ], self::phones()),
            'sameAs' => array_values(array_filter([config('radbest.facebook'), config('radbest.instagram')])),
        ]);
    }

    public static function website(): array
    {
        $base = self::base();

        return [
            '@type' => 'WebSite',
            '@id' => $base.'/#website',
            'url' => $base.'/',
            'name' => config('seo.site_name'),
            'inLanguage' => config('seo.language'),
            'publisher' => ['@id' => $base.'/#organization'],
        ];
    }

    /** The full JSON-LD graph for one page. */
    public static function graph(string $key, array $page): array
    {
        $cfg = config("seo.pages.$key", []);
        $url = self::canonical($key);
        $img = self::image($key);
        $graph = [self::organization(), self::website()];

        $node = array_filter([
            '@type' => $cfg['type'] ?? 'WebPage',
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $page['title'],
            'description' => $page['description'],
            'inLanguage' => config('seo.language'),
            'isPartOf' => ['@id' => self::base().'/#website'],
            'about' => ['@id' => self::base().'/#organization'],
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $img['url'], 'width' => $img['width'], 'height' => $img['height']],
            'breadcrumb' => $key === 'home' ? null : ['@id' => $url.'#breadcrumb'],
            'mainEntity' => ! empty($cfg['items']) ? ['@id' => $url.'#list'] : null,
        ]);
        $graph[] = $node;

        if ($key !== 'home') {
            $graph[] = [
                '@type' => 'BreadcrumbList',
                '@id' => $url.'#breadcrumb',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => self::base().'/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => self::crumbName($page['title']), 'item' => $url],
                ],
            ];
        }

        if (! empty($cfg['items'])) {
            $graph[] = [
                '@type' => 'ItemList',
                '@id' => $url.'#list',
                'itemListElement' => array_map(fn ($i, $n) => [
                    '@type' => 'ListItem',
                    'position' => $n + 1,
                    'name' => $i[0],
                    'url' => $url.$i[1],
                ], $cfg['items'], array_keys($cfg['items'])),
            ];
        }

        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }

    /** "Office Furniture Supplier in Addis Ababa | RAD Best Trading" -> "Office Furniture Supplier in Addis Ababa" */
    private static function crumbName(string $title): string
    {
        return trim(explode('|', $title)[0]);
    }

    /** Pages that exist in the sitemap: every key in config/pages.php with a named route. */
    public static function sitemapKeys(): array
    {
        return array_values(array_filter(array_keys(config('pages')), fn ($k) => Route::has($k)));
    }
}
