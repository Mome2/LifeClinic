<?php

namespace App\Http\Controllers\Public\GET;

use App\Models\Clinic;
use App\Models\Branch;
use App\Http\Controllers\Controller;

class ContactPageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        $clinic = Clinic::query()->firstOrFail();

        $branches = Branch::active()->get();

        return view('public.contact', compact('clinic', 'branches'));
    }
}
