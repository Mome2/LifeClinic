<?php

namespace App\Http\Controllers;

use App\Models\Specialization;

class HomePageController extends Controller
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
