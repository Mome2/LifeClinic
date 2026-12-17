<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\AppointmentRequest as Appointment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    public function index(): View
    {
        return $this->page('home');
    }

    public function page(string $page): View
    {
        abort_unless(in_array($page, ['home', 'about', 'services', 'doctors', 'prices', 'gallery', 'contact'], true), 404);

        return view('public.page', [
            'page' => $page,
            'services' => config('clinic.services'),
            'hours' => config('clinic.hours'),
            'whatsapp' => config('clinic.whatsapp'),
            'mapUrl' => config('clinic.map_url'),
            'doctors' => config('clinic.doctors'),
            'prices' => config('clinic.prices'),
            'gallery' => config('clinic.gallery'),
            'testimonials' => config('clinic.testimonials'),
        ]);
    }

    public function storeAppointment(StoreAppointmentRequest $request): RedirectResponse
    {
        Appointment::create($request->validated());

        return redirect()->back()->with('appointment_sent', true)->withFragment('appointment');
    }
}
