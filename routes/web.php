<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/* ---- Pages ---- */
Route::get('/', [PageController::class, 'show'])->defaults('key', 'home')->name('home');

foreach (['office-furniture', 'fsl-lighting', 'window-blinds', 'carpet-tiles', 'silicone-sealant', 'facade-systems', 'request-quote'] as $slug) {
    Route::get("/$slug", [PageController::class, 'show'])->defaults('key', $slug)->name($slug);
}

/* ---- SEO ---- */
Route::get('/sitemap.xml', \App\Http\Controllers\SitemapController::class)->name('sitemap');

/* ---- Retired draft-1 URLs ---- */
Route::redirect('/commercial-furniture', '/office-furniture#commercial', 301);
Route::redirect('/custom-furniture', '/office-furniture#custom', 301);
Route::redirect('/silicon-sealant', '/silicone-sealant', 301);
Route::redirect('/led-lights', '/fsl-lighting', 301);

/* ---- Old static *.html URLs keep working ---- */
Route::get('/index.html', fn () => redirect()->route('home', [], 301));
Route::get('/{page}.html', function (string $page) {
    abort_unless(Route::has($page), 404);

    return redirect()->route($page, [], 301);
})->where('page', '[a-z-]+');
