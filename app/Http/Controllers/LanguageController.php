<?php

namespace App\Http\Controllers;

use App\Support\Locales;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    /**
     * Remembers the chosen language and returns to the page the visitor came from, in that
     * language if it has been translated.
     */
    public function update(Request $request, string $locale): RedirectResponse
    {
        session()->put(Locales::SESSION_KEY, $locale);

        $previous = $this->previousPath($request);
        if ($previous === null) {
            return redirect(Locales::path('home', $locale));
        }

        $page = Locales::find($previous);
        if ($page !== null) {
            return redirect(Locales::path($page['page'], $locale));
        }

        return redirect($previous);
    }

    /**
     * The path of the referring page, if it belongs to this site.
     */
    private function previousPath(Request $request): ?string
    {
        $referer = (string) $request->headers->get('referer');
        $parts = parse_url($referer);

        if (empty($parts['host']) || strcasecmp($parts['host'], $request->getHost()) !== 0) {
            return null;
        }

        $path = '/' . ltrim($parts['path'] ?? '', '/');

        return isset($parts['query']) ? $path . '?' . $parts['query'] : $path;
    }
}
