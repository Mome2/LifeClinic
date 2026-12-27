<?php

namespace App\Http\Controllers\Public\POST;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequestPOST;
use App\Models\PublicAppointmentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AppointmentRequestController extends Controller
{
    public function __invoke(StoreAppointmentRequestPOST $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['cf-turnstile-response']);

        DB::transaction(function () use ($data): void {
            // Lock matching rows for the slot when supported by the DB driver
            $booked = PublicAppointmentRequest::query()
                ->where('branch_id', $data['branch_id'])
                ->whereDate('date', $data['date'])
                ->where('time', $data['time'])
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->lockForUpdate()
                ->count();

            if ($booked >= StoreAppointmentRequestPOST::MAX_PER_SLOT) {
                throw ValidationException::withMessages([
                    'time' => __('public.booking.slot_full'),
                ]);
            }

            PublicAppointmentRequest::create($data);
        });

        return redirect()
            ->back()
            ->with('appointment_request_sent', __('public.booking.success'))
            ->withFragment('booking-section');
    }
}
