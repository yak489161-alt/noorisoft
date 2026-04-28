<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PortfolioController extends Controller
{
    /**
     * Render a portfolio project detail page.
     *
     * Each slug routes to a dedicated detail view:
     *   - hawala-hub          → full product detail page
     *   - mobile-service-app  → Android-only mobile app detail (live, distribution-limited)
     *   - business-website    → coming-soon stub (not yet launched)
     */
    public function show(string $slug): Response
    {
        return match ($slug) {
            'hawala-hub'         => response()->view('portfolio.hawala-hub'),
            'mobile-service-app' => response()->view('portfolio.android-app',  ['slug' => $slug]),
            'business-website'   => response()->view('portfolio.coming-soon',  ['slug' => $slug]),
            default              => throw new NotFoundHttpException(),
        };
    }
}
