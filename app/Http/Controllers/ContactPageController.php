<?php

namespace App\Http\Controllers;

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
