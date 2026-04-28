<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PortfolioController extends Controller
{
    /**
     * Render a portfolio project detail page.
     *
     * Only Hawala Hub has a real detail view today; the other slugs are
     * registered for routing parity but render a "coming soon" stub
     * (they're either pre-launch or Android-only mobile apps without
     * a dedicated marketing page yet).
     */
    public function show(string $slug): Response
    {
        return match ($slug) {
            'hawala-hub'        => response()->view('portfolio.hawala-hub'),
            'mobile-service-app',
            'business-website'  => response()->view('portfolio.coming-soon', ['slug' => $slug]),
            default             => throw new NotFoundHttpException(),
        };
    }
}
