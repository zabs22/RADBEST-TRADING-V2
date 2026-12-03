<?php

namespace Tests\Feature;

use Tests\TestCase;

class PagesTest extends TestCase
{
    private const PAGES = ['/', '/office-furniture', '/fsl-lighting', '/window-blinds', '/carpet-tiles', '/silicone-sealant', '/facade-systems', '/request-quote'];

    public function test_every_page_loads_with_its_seo_tags_and_shared_chrome(): void
    {
        foreach (self::PAGES as $uri) {
            $this->get($uri)->assertOk()
                ->assertSee('<title>', false)
                ->assertSee('rel="canonical"', false)
                ->assertSee('property="og:title"', false)
                ->assertSee('class="site-header"', false)
                ->assertSee('class="site-footer on-dark"', false)
                ->assertSee('class="float-dock"', false);
        }
    }

    public function test_page_assets_resolve_to_files_in_public(): void
    {
        foreach (self::PAGES as $uri) {
            preg_match_all('~(?:href|src)="http://localhost/((?:css|js|images)/[^"]+)"~', $this->get($uri)->getContent(), $m);
            $this->assertNotEmpty($m[1], "no assets found on $uri");
            foreach (array_unique($m[1]) as $asset) {
                $this->assertFileExists(public_path($asset), "$uri references missing $asset");
            }
        }
    }

    public function test_retired_and_html_urls_redirect_permanently(): void
    {
        $this->get('/index.html')->assertStatus(301)->assertRedirect('/');
        $this->get('/fsl-lighting.html')->assertStatus(301)->assertRedirect('/fsl-lighting');
        $this->get('/led-lights')->assertStatus(301)->assertRedirect('/fsl-lighting');
        $this->get('/silicon-sealant')->assertStatus(301)->assertRedirect('/silicone-sealant');
        $this->get('/commercial-furniture')->assertStatus(301);
    }

    public function test_unknown_url_shows_the_custom_404(): void
    {
        $this->get('/nope')->assertNotFound()->assertSee('We could not find that page');
    }

    public function test_contact_details_come_from_config(): void
    {
        $this->get('/')->assertSee('mailto:'.config('radbest.email'), false)
            ->assertSee('https://wa.me/'.config('radbest.wa'), false);
    }

    public function test_brand_and_product_names_use_title_case(): void
    {
        foreach (self::PAGES as $uri) {
            $html = $this->get($uri)->getContent();
            $this->assertStringNotContainsString('Wacker', $html, "$uri has \"Wacker\" instead of \"WACKER\"");
            $this->assertStringNotContainsString('Made-To-Measure', $html, "$uri has Made-To-Measure");
        }

        $this->get('/office-furniture')
            ->assertSee('<figcaption>Executive Chairs</figcaption>', false)
            ->assertSee('Custom &amp; Made-to-Measure', false);
        $this->get('/fsl-lighting')->assertSee('<li>Filament Bulbs</li>', false)->assertSee('<li>RGB &amp; Tunable White</li>', false);
        $this->get('/carpet-tiles')->assertSee('Colourway 2, Light Mustard', false);
    }
}
