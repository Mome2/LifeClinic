<?php

namespace App\Http\Controllers\Public\GET;

use App\Models\GalleryItem;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;

class GallaryPageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        $galleryItems = GalleryItem::query()
            ->active()
            ->ordered()
            ->get();
        $videos = collect(
            File::isDirectory(public_path('videos'))
                ? File::files(public_path('videos'))
                : []
        )
            ->filter(fn($video) => strtolower($video->getExtension()) === 'mp4')
            ->sortBy(fn($video) => $video->getFilename(), SORT_NATURAL | SORT_FLAG_CASE)
            ->map(fn($video) => asset('videos/' . rawurlencode($video->getFilename())))
            ->values();
        return view('public.gallery', compact('galleryItems', 'videos'));
    }
}
