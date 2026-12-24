<?php

namespace App\Services\Navigation;

use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;

class MenuBuilder
{
    private ?array $tree = null;

    /** Sidebar tree, ready to print. Built once per request. */
    public function tree(User $user): array
    {
        return $this->tree ??= MenuItem::query()
            ->roots()
            ->active()
            ->ordered()
            ->with(['resource', 'children' => fn($query) => $query->active()->ordered()->with('resource')])
            ->get()
            ->map(fn(MenuItem $item) => $this->node($item, $user))
            ->filter()
            ->values()
            ->all();
    }

    public function breadcrumbs(User $user): array
    {
        $trail = [];

        foreach ($this->tree($user) as $node) {
            if (! $node['active']) {
                continue;
            }

            $trail[] = $node['label'];

            foreach ($node['children'] as $child) {
                if ($child['active']) {
                    $trail[] = $child['label'];
                }
            }

            break;
        }

        $crumbs = array_map(fn(string $label) => ['label' => $label, 'url' => null], $trail);

        if (! request()->routeIs('app')) {
            array_unshift($crumbs, [
                'label' => __('app.breadcrumb.home'),
                'url' => route('app', ['locale' => app()->getLocale()]),
            ]);
        }

        return $crumbs;
    }

    /** Used by the middleware. Routes that are not in the menu stay open to logged-in users. */
    public function canAccessRoute(User $user, string $routeName): bool
    {
        $item = MenuItem::query()->with('resource')->where('route_name', $routeName)->first();

        if ($item === null) {
            return true;
        }

        return $item->is_active && $this->allows($item, $user);
    }

    public function allows(MenuItem $item, User $user): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($item->resource === null) {
            return true;
        }

        if ($item->resource->model === null) {
            return false;
        }

        return Gate::forUser($user)->allows('viewAny', $item->resource->model);
    }

    private function node(MenuItem $item, User $user): ?array
    {
        if ($item->route_name !== null) {
            return $this->isAvailable($item, $user) ? $this->leaf($item) : null;
        }

        $children = $item->children
            ->filter(fn(MenuItem $child) => $this->isAvailable($child, $user))
            ->map(fn(MenuItem $child) => $this->leaf($child))
            ->values()
            ->all();

        if ($children === []) {
            return null;
        }

        return [
            'label' => $item->localized_name,
            'icon' => $item->icon,
            'url' => null,
            'active' => in_array(true, array_column($children, 'active'), true),
            'children' => $children,
        ];
    }

    private function leaf(MenuItem $item): array
    {
        return [
            'label' => $item->localized_name,
            'icon' => $item->icon,
            'url' => route($item->route_name, ['locale' => app()->getLocale()]),
            'active' => request()->routeIs(
                $item->route_name,
                Str::replaceLast('.index', '.*', $item->route_name),
            ),
            'children' => [],
        ];
    }

    private function isAvailable(MenuItem $item, User $user): bool
    {
        return $item->route_name !== null
            && Route::has($item->route_name)
            && $this->allows($item, $user);
    }
}
