<?php

namespace App\Http\Controllers\Public\POST;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequestPOST;
use App\Models\PublicAppointmentRequest;
use Illuminate\Http\RedirectResponse;

class PublicAppointmentRequestController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(StoreAppointmentRequestPOST $request): RedirectResponse
    {
        PublicAppointmentRequest::create($request->validated());

        return redirect()->back()->with('appointment_sent', true)->withFragment('appointment');
    }
}
