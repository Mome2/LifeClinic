<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'max:25', 'regex:/^[0-9+()\s-]{8,25}$/'],
            'service' => ['required', 'string', Rule::in(array_keys(config('clinic.services')))],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', 'date_format:H:i'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            $date = null;
            $time = $this->input('preferred_time');

            if (is_string($this->input('preferred_date')) && strtotime($this->input('preferred_date')) !== false) {
                $date = \Illuminate\Support\Carbon::parse($this->input('preferred_date'));
            }

            if ($date && $date->isFriday()) {
                $validator->errors()->add('preferred_date', __('public.booking.closed_day'));
            }

            if (is_string($time) && ($time < '16:00' || $time > '22:00')) {
                $validator->errors()->add('preferred_time', __('public.booking.hours_error'));
            }
        }];
    }

    public function attributes(): array
    {
        $attributes = __('validation.attributes');

        return is_array($attributes) ? $attributes : [];
    }
}
