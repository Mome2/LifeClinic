<?php

namespace App\Http\Requests;

use App\Models\PublicAppointmentRequest;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Rules\Turnstile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Illuminate\Support\Carbon;

class StoreAppointmentRequestPOST extends FormRequest
{
    public const ALLOWED_TIME_SLOTS = [
        '16:00:00',
        '17:00:00',
        '18:00:00',
        '19:00:00',
        '20:00:00',
        '21:00:00',
        '22:00:00',
    ];

    public const MAX_PER_SLOT = 5;
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_name' => [
                'required',
                'string',
                'min:2',
                'max:120',
            ],

            'phone' => [
                'required',
                'string',
                'max:25',
                'regex:/^[0-9+()\s-]{8,25}$/',
            ],

            'whatsapp' => [
                'nullable',
                'string',
                'max:25',
                'regex:/^[0-9+()\s-]{8,25}$/',
            ],

            'service' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    if (! is_string($value) || ! preg_match('/^(service|package):(\d+)$/', $value, $matches)) {
                        $fail(__('validation.exists', ['attribute' => $attribute]));
                        return;
                    }

                    [$full, $type, $id] = $matches;

                    $exists = $type === 'service'
                        ? Service::whereKey($id)->where('is_active', true)->exists()
                        : ServicePackage::whereKey($id)
                        ->where('is_active', true)
                        ->whereHas('service', fn($query) => $query->where('is_active', true))
                        ->exists();

                    if (! $exists) {
                        $fail(__('validation.exists', ['attribute' => $attribute]));
                    }
                },
            ],

            'date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'time' => [
                'required',
                'string',
                Rule::in(self::ALLOWED_TIME_SLOTS),
            ],

            'branch_id' => [
                'required',
                'integer',
                Rule::exists('branches', 'id')->where(
                    fn($query) => $query
                        ->where('is_active', true)
                        ->whereNull('deleted_at')
                ),
            ],

            'cf-turnstile-response' => [
                'required',
                'string',
                new Turnstile($this->ip()),
            ],

            'message' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'is_insurance_patient' => [
                'required',
                'boolean',
            ],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return parent::getRedirectUrl() . '#booking-section';
    }


    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $date = $this->input('date');
                $branchId = $this->input('branch_id');
                $time = $this->input('time');

                if (is_string($date) && strtotime($date) !== false) {
                    $parsed = Carbon::parse($date);

                    if ($parsed->isFriday()) {
                        $validator->errors()->add('date', __('public.booking.closed_day'));
                    }

                    if ($branchId && in_array($time, self::ALLOWED_TIME_SLOTS, true)) {
                        $booked = PublicAppointmentRequest::query()
                            ->where('branch_id', $branchId)
                            ->whereDate('date', $parsed->toDateString())
                            ->where('time', $time)
                            ->whereNotIn('status', ['cancelled', 'rejected'])
                            ->count();

                        if ($booked >= self::MAX_PER_SLOT) {
                            $validator->errors()->add('time', __('public.booking.slot_full'));
                        }
                    }
                }
            },
        ];
    }
}
