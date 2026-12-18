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
        $locale = $this->resolver->resolve($request);

        $urlLocale = $request->route('locale');

        if ($request->isMethod('GET') && $urlLocale && $urlLocale !== $locale) {
            $url = "/{$locale}/" . implode('/', array_slice($request->segments(), 1));
            $query = $request->getQueryString();

            return redirect($query ? "{$url}?{$query}" : $url);
        }

        return $next($request);
    }
}
