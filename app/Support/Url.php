<?php

namespace App\Support;

/**
 * URL helpers shared by the views: WhatsApp / mailto links encoded exactly like
 * JavaScript's encodeURIComponent, asset-aware srcsets and the route map handed to radbest.js.
 */
class Url
{
    public static function component(string $s): string
    {
        return strtr(rawurlencode($s), ['%27' => "'", '%21' => '!', '%2A' => '*', '%28' => '(', '%29' => ')']);
    }

    public static function whatsapp(string $text): string
    {
        return 'https://wa.me/'.config('radbest.wa').'?text='.self::component($text);
    }

    public static function mailto(string $subject): string
    {
        return 'mailto:'.config('radbest.email').'?subject='.self::component($subject);
    }

    /** "images/a-800.jpg 800w, images/a.jpg 1081w" -> same with asset() URLs */
    public static function srcset(string $srcset): string
    {
        return preg_replace_callback('~(?:images|css|js)/[^\s,]+~', fn ($m) => asset($m[0]), $srcset);
    }

    /** Page URLs for the site-search index in radbest.js */
    public static function routeMap(): array
    {
        return [
            'home' => route('home'),
            'office' => route('office-furniture'),
            'fsl' => route('fsl-lighting'),
            'blinds' => route('window-blinds'),
            'carpet' => route('carpet-tiles'),
            'sealant' => route('silicone-sealant'),
            'facade' => route('facade-systems'),
            'quote' => route('request-quote'),
        ];
    }
}
