<?php

namespace App\Http\Middleware;

use App\Services\Localization\LocaleResolver;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FixAuthURLsMiddleware
{

    public function __construct(
        protected LocaleResolver $resolver,
    ) {}
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = app()->getLocale();
        if ($request->isMethodSafe() && $request->route('locale') !== $locale) {
            $url = "/{$locale}/" . implode('/', array_slice($request->segments(), 1));
            $query = $request->getQueryString();

            return redirect($query ? "{$url}?{$query}" : $url);
        }

        return $next($request);
    }
}
