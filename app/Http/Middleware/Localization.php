<?php

namespace App\Http\Middleware;

use App\Support\Locales;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Picks the language for pages without a language of their own: the one chosen by the visitor,
 * else the one their browser prefers, else German. Pages with a fixed language override it with
 * {@see SetLocale}.
 */
class Localization
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session()->get(Locales::SESSION_KEY);
        if (!Locales::isSupported($locale)) {
            $locale = Locales::fromBrowser($request) ?? Locales::DEFAULT;
        }

        App::setLocale($locale);

        $response = $next($request);
        $response->headers->set('Content-Language', App::getLocale());

        return $response;
    }
}
