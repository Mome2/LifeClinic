<?php

namespace App\Http\Controllers\Public\GET;

use App\Http\Controllers\Controller;
use App\Models\Branch;

class ContactPageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        return view('public.contact', ['branches' => Branch::active()->get()]);
    }
}
