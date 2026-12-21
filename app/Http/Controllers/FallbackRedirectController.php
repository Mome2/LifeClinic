<?php

namespace App\Http\Controllers;

use App\Services\Localization\LocaleResolver;
use App\Services\Localization\LocaleUrlGenerator;
use Illuminate\Http\Request;

class FallbackRedirectController extends Controller
{
    public function __construct(protected LocaleUrlGenerator $urlGenerator) {}
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, LocaleResolver $resolver)
    {

        if (!$request->isMethodSafe()) {
            abort(404);
        }
        if (preg_match('/^[a-z]{2}$/', $request->segment(1))) {
            abort(404);
        }

        $locale = $resolver->resolve($request);

        $url = '/' . $locale . '/' . $request->path();

        if ($request->getQueryString()) {
            $url .= '?' . $request->getQueryString();
        }

        return redirect($url);
    }
}
