<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    /**
     * Switch the active locale and redirect back.
     */
    public function switch(Request $request, string $locale): RedirectResponse
    {
        $supported = config('app.supported_locales', ['en', 'fa', 'ps']);

        if (in_array($locale, $supported, true)) {
            session(['locale' => $locale]);
        }

        return redirect()->back();
    }
}
