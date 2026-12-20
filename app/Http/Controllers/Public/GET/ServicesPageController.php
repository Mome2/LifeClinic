<?php

namespace App\Http\Controllers\Public\GET;

use App\Models\Service;
use App\Models\ServicePackage;
use App\Http\Controllers\Controller;

class ServicesPageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $packages = ServicePackage::query()
            ->where('is_active', true)
            ->whereHas('service', function ($query) {
                $query->where('is_active', true);
            })
            ->with('service')
            ->orderBy('id')
            ->get();

        return view('public.services', compact('services', 'packages'));
    }
}
