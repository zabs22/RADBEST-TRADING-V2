<?php

namespace Tests\Feature;

use Tests\TestCase;

class SeoTest extends TestCase
{
    private const PAGES = ['/', '/office-furniture', '/fsl-lighting', '/window-blinds', '/carpet-tiles', '/silicone-sealant', '/facade-systems', '/request-quote'];

    public function test_canonical_is_the_clean_https_url_that_returns_200(): void
    {
        foreach (self::PAGES as $uri) {
            $html = $this->get($uri)->assertOk()->getContent();
            $expected = 'https://www.radbesttrading.com'.$uri;
            $this->assertStringContainsString('<link rel="canonical" href="'.$expected.'" />', $html, $uri);
            $this->assertStringContainsString('<meta property="og:url" content="'.$expected.'" />', $html, $uri);
            $this->assertStringNotContainsString('.html', $this->tag($html, 'canonical'), "$uri canonical still points at an .html alias");
        }
    }

    public function test_every_page_has_unique_title_and_description(): void
    {
        $titles = [];
        $descriptions = [];
        foreach (self::PAGES as $uri) {
            $html = $this->get($uri)->getContent();
            preg_match('~<title>(.*?)</title>~s', $html, $t);
            preg_match('~<meta name="description" content="([^"]+)"~', $html, $d);
            $this->assertNotEmpty($t[1] ?? '', "$uri has no title");
            $this->assertNotEmpty($d[1] ?? '', "$uri has no description");
            $titles[] = $t[1];
            $descriptions[] = $d[1];
        }
        $this->assertSame(count($titles), count(array_unique($titles)), 'duplicate <title>');
        $this->assertSame(count($descriptions), count(array_unique($descriptions)), 'duplicate meta description');
    }

    public function test_open_graph_and_twitter_tags_are_present_with_absolute_images(): void
    {
        foreach (self::PAGES as $uri) {
            $html = $this->get($uri)->getContent();
            foreach (['og:title', 'og:description', 'og:image', 'og:site_name', 'og:locale'] as $p) {
                $this->assertStringContainsString('property="'.$p.'"', $html, "$uri missing $p");
            }
            foreach (['twitter:card', 'twitter:title', 'twitter:image'] as $n) {
                $this->assertStringContainsString('name="'.$n.'"', $html, "$uri missing $n");
            }
            preg_match('~property="og:image" content="([^"]+)"~', $html, $m);
            $this->assertStringStartsWith('https://www.radbesttrading.com/images/', $m[1]);
            $this->assertFileExists(public_path(substr($m[1], strlen('https://www.radbesttrading.com/'))), "$uri og:image file is missing");
        }
    }

    public function test_every_page_has_exactly_one_h1(): void
    {
        foreach (self::PAGES as $uri) {
            $this->assertSame(1, preg_match_all('~<h1[\s>]~', $this->get($uri)->getContent()), "$uri must have exactly one <h1>");
        }
    }

    public function test_json_ld_is_valid_and_describes_the_organization_page_and_breadcrumb(): void
    {
        foreach (self::PAGES as $uri) {
            $html = $this->get($uri)->getContent();
            preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $html, $m);
            $data = json_decode($m[1] ?? '', true);
            $this->assertIsArray($data, "$uri has invalid JSON-LD");
            $types = collect($data['@graph'])->map(fn ($n) => (array) $n['@type'])->flatten();
            $this->assertTrue($types->contains('Organization'), "$uri lacks Organization");
            $this->assertTrue($types->contains('WebSite'), "$uri lacks WebSite");
            $this->assertSame($uri !== '/', $types->contains('BreadcrumbList'), "$uri breadcrumb schema");
        }
    }

    public function test_listing_pages_expose_an_item_list(): void
    {
        $html = $this->get('/fsl-lighting')->getContent();
        $this->assertStringContainsString('"ItemList"', $html);
        $this->assertStringContainsString('#type-magnetic', $html);
    }

    public function test_sitemap_lists_every_public_page_once(): void
    {
        $res = $this->get('/sitemap.xml')->assertOk();
        $this->assertStringContainsString('application/xml', $res->headers->get('Content-Type'));
        $xml = simplexml_load_string($res->getContent());
        $this->assertNotFalse($xml);
        $locs = array_map('strval', iterator_to_array($xml->url->loc ?? [], false));
        preg_match_all('~<loc>([^<]+)</loc>~', $res->getContent(), $m);
        $expected = array_map(fn ($u) => 'https://www.radbesttrading.com'.$u, self::PAGES);
        sort($expected);
        $got = $m[1];
        sort($got);
        $this->assertSame($expected, $got);
        $this->assertStringNotContainsString('.html', $res->getContent());
    }

    public function test_robots_txt_allows_public_pages_and_points_to_the_sitemap(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('User-agent: *', $robots);
        $this->assertStringContainsString('Allow: /', $robots);
        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertStringContainsString('Disallow: /api/', $robots);
        $this->assertStringContainsString('Sitemap: https://www.radbesttrading.com/sitemap.xml', $robots);
    }

    public function test_trailing_slash_urls_redirect_to_the_clean_url(): void
    {
        // the test client trims slashes itself, so exercise the middleware with raw requests
        $mw = new \App\Http\Middleware\NoTrailingSlash;
        $next = fn () => new \Illuminate\Http\Response('ok');

        $res = $mw->handle(\Illuminate\Http\Request::create('/office-furniture/'), $next);
        $this->assertSame(301, $res->getStatusCode());
        $this->assertSame(url('/office-furniture'), $res->headers->get('Location'));

        $res = $mw->handle(\Illuminate\Http\Request::create('/request-quote/?line=fsl'), $next);
        $this->assertSame(url('/request-quote?line=fsl'), $res->headers->get('Location'));

        $this->assertSame(200, $mw->handle(\Illuminate\Http\Request::create('/'), $next)->getStatusCode());
        $this->assertSame(200, $mw->handle(\Illuminate\Http\Request::create('/office-furniture'), $next)->getStatusCode());
    }

    public function test_404_is_not_indexed_and_has_no_canonical(): void
    {
        $html = $this->get('/nope')->assertNotFound()->getContent();
        $this->assertStringContainsString('noindex', $html);
        $this->assertStringNotContainsString('rel="canonical"', $html);
    }

    private function tag(string $html, string $rel): string
    {
        preg_match('~<link rel="'.$rel.'"[^>]*>~', $html, $m);

        return $m[0] ?? '';
    }
}
