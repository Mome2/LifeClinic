<?php

namespace App\Http\Controllers\Public\GET;

use App\Http\Controllers\Controller;

class PrivacyPageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        return view('public.privacy');
    }
}
