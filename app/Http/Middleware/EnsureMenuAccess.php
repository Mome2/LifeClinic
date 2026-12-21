<?php

namespace App\Http\Middleware;

use App\Services\Navigation\MenuBuilder;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMenuAccess
{
    public function __construct(protected MenuBuilder $menu) {}
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route()?->getName();
        $user = $request->user();

        abort_unless(
            $user && ($route === null || $this->menu->canAccessRoute($user, $route)),
            403,
        );
        return $next($request);
    }
}
