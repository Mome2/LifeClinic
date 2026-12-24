<?php

namespace App\Http\Requests;

use App\Rules\Turnstile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessagePOST extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'phone' => ['required', 'string', 'max:15'],
            'message' => ['required', 'string', 'max:2000'],
            'cf-turnstile-response' => ['required', 'string', new Turnstile($this->ip())],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return parent::getRedirectUrl() . '#contact-form';
    }
}
