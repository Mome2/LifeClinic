<?php

namespace App\Rules;

use Closure;
use App\Services\CloudflareTurnstile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class Turnstile implements ValidationRule
{
    public function __construct(
        private readonly ?string $ip = null,
    ) {}
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $service = app(CloudflareTurnstile::class);

        if (! $service->verify(is_string($value) ? $value : null, $this->ip)) {
            $fail(__('contact.captcha_failed'));
        }
    }
}
