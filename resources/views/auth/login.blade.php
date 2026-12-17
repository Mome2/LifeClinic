@extends('auth.layout')

@section('content')
    <div class="flex min-h-screen flex-col justify-center bg-gray-100 py-6 sm:py-12">
        <div class="relative py-3 sm:mx-auto sm:w-full sm:max-w-2xl">

            <div
                class="absolute inset-0 -skew-y-6 transform bg-gradient-to-r from-cyan-400 to-sky-500 shadow-lg sm:-rotate-6 sm:skew-y-0 sm:rounded-3xl">
            </div>

            <div class="relative bg-white px-4 py-10 shadow-lg sm:rounded-3xl sm:p-14">
                <div class="mx-auto max-w-lg">

                    <div class="relative z-20 mb-8 flex items-center justify-between gap-3">
                        <a href="{{ route('localized.home', ['locale' => app()->getLocale()]) }}">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('lifeclinic-logo.svg') }}" alt="Life Clinic"
                                    class="h-14 w-14 object-contain">

                                <span class="text-4xl font-bold text-gray-900">{{ __('public.brand') }}</span>
                            </div>
                        </a>

                        <x-locale-switcher />
                    </div>

                    <div>
                        <h1 class="text-3xl font-semibold text-gray-900">{{ __('login_title') }}</h1>
                        <p class="mt-3 text-base text-gray-600">
                            {{ __('login_description') }}
                        </p>
                    </div>

                    <form id="loginForm" action="{{ route('localized.login', ['locale' => app()->getLocale()]) }}"
                        method="POST">
                        @csrf

                        <div class="divide-y divide-gray-200">
                            <div class="space-y-8 py-8 text-lg leading-7 text-gray-700">

                                <div>
                                    <div class="relative">
                                        <input autocomplete="off" id="username" name="username" type="text"
                                            value="{{ old('username') }}" required autofocus
                                            class="@error('username') border-red-500 @else border-gray-300 @enderror peer h-12 w-full border-b-2 text-lg text-gray-900 placeholder-transparent focus:border-cyan-500 focus:outline-none"
                                            placeholder="{{ __('username_placeholder') }}" />

                                        <label for="username"
                                            class="absolute -top-5 start-0 text-base font-medium text-gray-700 transition-all peer-placeholder-shown:top-3 peer-placeholder-shown:text-lg peer-placeholder-shown:font-normal peer-focus:-top-5 peer-focus:text-base peer-focus:font-medium">
                                            {{ __('username') }}
                                        </label>
                                    </div>

                                    @error('username')
                                        <p class="mt-2 text-base text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <div class="relative">
                                        <input autocomplete="off" id="password" name="password" type="password" required
                                            class="@error('password') border-red-500 @else border-gray-300 @enderror peer h-12 w-full border-b-2 pe-16 text-lg text-gray-900 placeholder-transparent focus:border-cyan-500 focus:outline-none"
                                            placeholder="{{ __('password_placeholder') }}" />

                                        <label for="password"
                                            class="absolute -top-5 start-0 text-base font-medium text-gray-700 transition-all peer-placeholder-shown:top-3 peer-placeholder-shown:text-lg peer-placeholder-shown:font-normal peer-focus:-top-5 peer-focus:text-base peer-focus:font-medium">
                                            {{ __('password') }}
                                        </label>

                                        <button type="button" onclick="togglePassword('password', 'toggleText')"
                                            class="absolute end-0 top-3 text-sm text-gray-600 hover:text-gray-900 focus:outline-none">
                                            <span id="toggleText">{{ __('auth.show') }}</span>
                                        </button>
                                    </div>

                                    @error('password')
                                        <p class="mt-2 text-base text-red-600">{{ $message }}</p>
                                    @enderror

                                    @if ($errors->has('login'))
                                        <p class="mt-2 text-base text-red-600">
                                            {{ $errors->first('login') }}
                                        </p>
                                    @endif
                                </div>

                                {{-- Remember me + Forgot password --}}
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <input type="checkbox" id="remember" name="remember" value="1"
                                            class="h-5 w-5 rounded border-gray-300 text-cyan-600 focus:ring-cyan-500" />

                                        <label for="remember" class="text-base text-gray-700">
                                            {{ __('remember_me') }}
                                        </label>
                                    </div>

                                    <button type="button" onclick="openForgotPasswordModal()"
                                        class="text-base font-medium text-cyan-600 hover:text-cyan-700 focus:outline-none">
                                        {{ __('auth.forgot_password') }}
                                    </button>
                                </div>

                                <div>
                                    <button type="submit" id="submitButton"
                                        class="rounded-md bg-cyan-500 px-8 py-3 text-lg font-medium text-white transition hover:bg-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-90">
                                        <span id="buttonText">{{ __('login_submit') }}</span>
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

    <div id="forgotPasswordModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-sm" role="dialog"
        aria-modal="true">
        <div id="modalContent"
            class="max-h-[90vh] w-full max-w-md scale-95 transform overflow-y-auto rounded-2xl bg-white opacity-0 shadow-2xl transition-all duration-300">

            <div class="flex items-center justify-between border-b border-gray-200 p-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-cyan-100">
                        <svg class="h-5 w-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">{{ __('auth.forgot_password_title') }}</h3>
                </div>
                <button type="button" onclick="closeForgotPasswordModal()"
                    class="text-gray-400 hover:text-gray-600 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-6">
                <div class="mb-6 rounded border-s-4 border-yellow-400 bg-yellow-50 p-4">
                    <div class="flex">
                        <div class="shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ms-3">
                            <p class="text-base text-yellow-700">
                                {{ __('auth.forgot_password_message') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mb-6 rounded-lg bg-gradient-to-br from-cyan-50 to-sky-50 p-6">
                    <h4 class="mb-4 flex items-center gap-3 text-lg font-semibold text-gray-800">
                        <svg class="h-5 w-5 shrink-0 text-cyan-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {{ __('auth.contact_admin') }}
                    </h4>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3 text-gray-700">
                            <svg class="h-5 w-5 shrink-0 text-cyan-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span class="text-base font-medium">Dr. Abdallah Harraz</span>
                        </div>
                        <div class="flex items-center gap-3 text-gray-700">
                            <svg class="h-5 w-5 shrink-0 text-cyan-600" fill="currentColor" viewBox="0 0 16 16">
                                <path
                                    d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z" />
                            </svg>
                            <span class="text-base">0123456789</span>
                        </div>
                    </div>
                </div>

                <p class="text-base text-gray-600">
                    {{ __('auth.forgot_password_instructions') }}
                </p>
            </div>

            <div class="flex justify-end rounded-b-2xl bg-gray-50 px-6 py-4">
                <button type="button" onclick="closeForgotPasswordModal()"
                    class="rounded-md bg-cyan-500 px-8 py-3 text-lg font-medium text-white transition hover:bg-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2">
                    {{ __('auth.understood') }}
                </button>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('loginForm');
        const submitButton = document.getElementById('submitButton');
        const buttonText = document.getElementById('buttonText');
        const buttonLoader = document.getElementById('buttonLoader');
        const forgotModal = document.getElementById('forgotPasswordModal');
        const modalContent = document.getElementById('modalContent');

        // Loading animation on submit
        form.addEventListener('submit', function() {
            submitButton.disabled = true;
            buttonText.classList.add('hidden');
            buttonLoader.classList.remove('hidden');
        });

        // Reset the button if the user comes back with the Back button
        window.addEventListener('pageshow', function() {
            submitButton.disabled = false;
            buttonText.classList.remove('hidden');
            buttonLoader.classList.add('hidden');
        });

        // Show / hide password
        function togglePassword(inputId, toggleTextId) {
            const input = document.getElementById(inputId);
            const toggleText = document.getElementById(toggleTextId);
            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';
            toggleText.textContent = isHidden ? @json(__('auth.hide')) : @json(__('auth.show'));
        }

        // Open forgot password modal
        function openForgotPasswordModal() {
            forgotModal.classList.remove('hidden');
            forgotModal.classList.add('flex');

            // Animate in
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        // Close forgot password modal
        function closeForgotPasswordModal() {
            // Animate out
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');

            setTimeout(() => {
                forgotModal.classList.add('hidden');
                forgotModal.classList.remove('flex');
            }, 300);
        }

        // Close modal when clicking the dark overlay
        forgotModal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeForgotPasswordModal();
            }
        });

        // Close modal with the ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !forgotModal.classList.contains('hidden')) {
                closeForgotPasswordModal();
            }
        });
    </script>
@endsection
