<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    /** Renders resources/views/pages/{key}.blade.php with the matching entry of config/pages.php */
    public function show(string $key): View
    {
        abort_unless(config()->has("pages.$key"), 404);

        return view("pages.$key", ['key' => $key, 'page' => config("pages.$key")]);
    }
}
