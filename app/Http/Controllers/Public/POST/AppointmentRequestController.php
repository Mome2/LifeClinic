<?php

namespace App\Http\Controllers\Public\POST;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequestPOST;
use App\Models\PublicAppointmentRequest;
use Illuminate\Http\RedirectResponse;

class AppointmentRequestController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(StoreAppointmentRequestPOST $request): RedirectResponse
    {
        PublicAppointmentRequest::create($request->validated());

        return redirect()
            ->back()
            ->with('appointment_request_sent', __('public.booking.success'))
            ->withFragment('booking-section');
    }
}
