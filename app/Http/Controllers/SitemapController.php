<?php

namespace App\Http\Controllers;

use App\Support\Seo;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    /** /sitemap.xml: every public page in config/pages.php, cached until a page file or config changes. */
    public function __invoke(): Response
    {
        $keys = Seo::sitemapKeys();
        $mtimes = array_map(fn ($k) => $this->lastModified($k), $keys);
        $version = md5(implode(',', $mtimes).config('seo.base_url'));

        $xml = Cache::store('file')->remember("sitemap.$version", 86400, fn () => $this->build($keys));

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    private function lastModified(string $key): int
    {
        $files = [resource_path("views/pages/$key.blade.php"), config_path('pages.php'), config_path('seo.php')];

        return max(array_map(fn ($f) => is_file($f) ? filemtime($f) : 0, $files));
    }

    private function build(array $keys): string
    {
        $out = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">'."\n";

        foreach ($keys as $key) {
            $cfg = config("seo.pages.$key", []);
            $img = Seo::image($key);
            $out .= "  <url>\n";
            $out .= '    <loc>'.e(Seo::canonical($key))."</loc>\n";
            $out .= '    <lastmod>'.date('c', $this->lastModified($key))."</lastmod>\n";
            $out .= '    <changefreq>'.($cfg['changefreq'] ?? 'monthly')."</changefreq>\n";
            $out .= '    <priority>'.($cfg['priority'] ?? '0.5')."</priority>\n";
            $out .= '    <image:image><image:loc>'.e($img['url']).'</image:loc><image:title>'.e($img['alt'])."</image:title></image:image>\n";
            $out .= "  </url>\n";
        }

        return $out.'</urlset>'."\n";
    }
}
