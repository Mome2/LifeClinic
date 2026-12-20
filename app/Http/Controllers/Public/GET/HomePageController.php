<?php

namespace App\Http\Controllers\Public\GET;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\GalleryItem;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\Specialization;

class HomePageController extends Controller
{
    public function __invoke()
    {
        $branchCount = Branch::query()
            ->where('is_active', true)
            ->count();

        $specializationCount = Specialization::query()
            ->where('is_active', true)
            ->count();

        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(4)
            ->get();

        $packages = ServicePackage::query()
            ->where('is_active', true)
            ->whereHas('service', fn($query) => $query->where('is_active', true))
            ->with('service')
            ->orderBy('id')
            ->get();

        $branches = Branch::query()
            ->active()
            ->get();

        $galleryItems = GalleryItem::query()
            ->active()
            ->ordered()
            ->limit(4)
            ->get();

        return view('public.home', compact(
            'branchCount',
            'specializationCount',
            'services',
            'packages',
            'branches',
            'galleryItems',
        ));
    }
}
