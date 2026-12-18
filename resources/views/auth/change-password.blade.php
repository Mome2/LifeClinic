@extends('auth.layout')

@section('content')
    <div class="flex min-h-screen flex-col justify-center bg-gray-100 py-6 sm:py-12">
        <div class="relative py-3 sm:mx-auto sm:w-full sm:max-w-2xl">

            <div
                class="absolute inset-0 -skew-y-6 transform bg-gradient-to-r from-cyan-400 to-sky-500 shadow-lg sm:-rotate-6 sm:skew-y-0 sm:rounded-3xl">
            </div>

            <div class="relative bg-white px-4 py-10 shadow-lg sm:rounded-3xl sm:p-14">
                <div class="mx-auto max-w-lg">

                    {{-- Brand + locale switcher in the same row --}}
                    <div class="relative z-20 mb-8 flex items-center justify-between gap-3">
                        <a href="{{ route('localized.dashboard', ['locale' => app()->getLocale()]) }}">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('lifeclinic-logo.svg') }}" alt="Life Clinic"
                                    class="h-14 w-14 object-contain">

                                <span class="text-2xl font-bold text-gray-900">{{ __('public.brand') }}</span>
                            </div>
                        </a>
                    </div>

                    <div>
                        <h1 class="text-3xl font-semibold text-gray-900">{{ __('auth.change_password_title') }}</h1>
                        <p class="mt-3 text-base text-gray-600">
                            {{ __('auth.change_password_description') }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('localized.password.update', ['locale' => app()->getLocale()]) }}"
                        id="changePasswordForm">
                        @csrf

                        <div class="divide-y divide-gray-200">
                            <div class="space-y-8 py-8 text-lg leading-7 text-gray-700">

                                {{-- Current Password --}}
                                <div class="relative">
                                    <input autocomplete="current-password" id="current_password" name="current_password"
                                        type="password" required autofocus
                                        class="@error('current_password') border-red-500 @else border-gray-300 @enderror peer h-12 w-full border-b-2 pe-16 text-lg text-gray-900 placeholder-transparent focus:border-cyan-500 focus:outline-none"
                                        placeholder="{{ __('auth.current_password') }}" />

                                    <label for="current_password"
                                        class="absolute -top-5 start-0 text-base font-medium text-gray-700 transition-all peer-placeholder-shown:top-3 peer-placeholder-shown:text-lg peer-placeholder-shown:font-normal peer-focus:-top-5 peer-focus:text-base peer-focus:font-medium">
                                        {{ __('auth.current_password') }}
                                    </label>

                                    <button type="button" onclick="togglePassword('current_password', 'toggleText1')"
                                        class="absolute end-0 top-3 text-sm text-gray-600 hover:text-gray-900 focus:outline-none">
                                        <span id="toggleText1">{{ __('auth.show') }}</span>
                                    </button>

                                    @error('current_password')
                                        <p class="mt-1 text-base text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- New Password --}}
                                <div class="relative">
                                    <input autocomplete="new-password" id="password" name="password" type="password"
                                        required
                                        class="@error('password') border-red-500 @else border-gray-300 @enderror peer h-12 w-full border-b-2 pe-16 text-lg text-gray-900 placeholder-transparent focus:border-cyan-500 focus:outline-none"
                                        placeholder="{{ __('auth.new_password') }}" />

                                    <label for="password"
                                        class="absolute -top-5 start-0 text-base font-medium text-gray-700 transition-all peer-placeholder-shown:top-3 peer-placeholder-shown:text-lg peer-placeholder-shown:font-normal peer-focus:-top-5 peer-focus:text-base peer-focus:font-medium">
                                        {{ __('auth.new_password') }}
                                    </label>

                                    <button type="button" onclick="togglePassword('password', 'toggleText2')"
                                        class="absolute end-0 top-3 text-sm text-gray-600 hover:text-gray-900 focus:outline-none">
                                        <span id="toggleText2">{{ __('auth.show') }}</span>
                                    </button>

                                    @error('password')
                                        <p class="mt-1 text-base text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Confirm Password --}}
                                <div class="relative">
                                    <input autocomplete="new-password" id="password_confirmation"
                                        name="password_confirmation" type="password" required
                                        class="peer h-12 w-full border-b-2 border-gray-300 pe-16 text-lg text-gray-900 placeholder-transparent focus:border-cyan-500 focus:outline-none"
                                        placeholder="{{ __('auth.confirm_password') }}" />

                                    <label for="password_confirmation"
                                        class="absolute -top-5 start-0 text-base font-medium text-gray-700 transition-all peer-placeholder-shown:top-3 peer-placeholder-shown:text-lg peer-placeholder-shown:font-normal peer-focus:-top-5 peer-focus:text-base peer-focus:font-medium">
                                        {{ __('auth.confirm_password') }}
                                    </label>

                                    <button type="button" onclick="togglePassword('password_confirmation', 'toggleText3')"
                                        class="absolute end-0 top-3 text-sm text-gray-600 hover:text-gray-900 focus:outline-none">
                                        <span id="toggleText3">{{ __('auth.show') }}</span>
                                    </button>
                                    @error('password')
                                        <p class="mt-1 text-base text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Submit --}}
                                <div>
                                    <button type="submit" id="submitButton"
                                        class="w-full rounded-md bg-cyan-500 px-8 py-3 text-lg font-medium text-white transition hover:bg-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-90">
                                        <span id="buttonText">{{ __('Update') }}</span>
                                        <span id="buttonLoader" class="hidden">
                                            <svg class="mx-auto h-6 w-6 animate-spin" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                    stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor"
                                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                </path>
                                            </svg>
                                        </span>
                                    </button>
                                </div>

                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        // Loading animation
        document.getElementById('changePasswordForm').addEventListener('submit', function() {
            document.getElementById('submitButton').disabled = true;
            document.getElementById('buttonText').classList.add('hidden');
            document.getElementById('buttonLoader').classList.remove('hidden');
        });

        // Toggle password visibility
        function togglePassword(inputId, toggleTextId) {
            const input = document.getElementById(inputId);
            const toggleText = document.getElementById(toggleTextId);

            if (input.type === 'password') {
                input.type = 'text';
                toggleText.textContent = @json(__('auth.hide'));
            } else {
                input.type = 'password';
                toggleText.textContent = @json(__('auth.show'));
            }
        }
    </script>
@endsection
