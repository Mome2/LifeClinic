@if ($turnstile->isConfigured())
    <div {{ $attributes }}>
        <div class="cf-turnstile" data-sitekey="{{ config('app.turnstile.site_key') }}" required data-theme="light"></div>

        @error('cf-turnstile-response')
            <p class="mt-2 text-sm text-red-600">
                {{ $message }}
            </p>
        @enderror
    </div>
@endif
