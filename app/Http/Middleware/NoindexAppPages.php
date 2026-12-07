<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keeps the app's workflow pages out of Google (WFS Phase 2, item 8).
 *
 * Search Console listed 32 app URLs as indexed: steps (/step/1/...), the
 * parameterized /goto?m=1&c=... links, the thank-you page and others. They
 * are steps of a quote, not landing pages. Every response except the public
 * entry page (/) gets "X-Robots-Tag: noindex, nofollow".
 *
 * robots.txt keeps allowing everything on purpose: if it blocked these URLs,
 * Google could not fetch them and would never see the noindex.
 */
class NoindexAppPages
{
    /** Paths that stay indexable (the public entry page). */
    private const INDEXABLE = ['/'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $path = '/' . ltrim($request->path(), '/');
        if (! in_array($path, self::INDEXABLE, true) || $request->getQueryString() !== null) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
