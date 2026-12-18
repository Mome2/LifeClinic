<?php

namespace App\Http\Controllers\Public\GET;

use App\Http\Controllers\Controller;
use App\Models\Specialization;

class ServicesPageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        return view('public.home', [
            'Specializations' => Specialization::count(),
        ]);
    }
}
