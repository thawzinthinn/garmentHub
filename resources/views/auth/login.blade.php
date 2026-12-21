<x-guest-layout maxWidth="max-w-md">
    <div class="mb-6 py-2">
        <h1 class="text-[22px] font-normal tracking-tight text-slate-900">Login</h1>
        <p class="mt-1 text-sm leading-6 text-slate-500">Enter your details to access your account.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if ($errors->has('oauth'))
        <div role="alert" class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-3 text-sm text-rose-800">
            {{ $errors->first('oauth') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" data-recaptcha-action="login">
        @csrf
        <input type="hidden" name="recaptcha_token" value="">

        <div class="mb-3">
            <x-input-label for="email" :value="__('Email')" :required="true" />
            <x-text-input id="email" class="mt-1 w-full rounded-2xl border-slate-300 px-5 py-3.5 shadow-none focus:border-[#005BFF] focus:ring-[#005BFF]/15" type="email" name="email" :value="old('email')" autofocus
                autocomplete="username" placeholder="you@company.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-3">
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" :required="true" />
                @if (Route::has('password.request'))
                <a class="text-xs font-medium text-slate-500 hover:text-[#005BFF] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#005BFF]"
                        href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
                @endif
            </div>
            <div x-data="{ showPassword: false }" class="mt-1" style="position: relative;">
                <x-text-input id="password" class="w-full rounded-2xl border-slate-300 px-5 py-3.5 pr-12 shadow-none focus:border-[#005BFF] focus:ring-[#005BFF]/15" x-bind:type="showPassword ? 'text' : 'password'"
                    name="password" autocomplete="current-password" placeholder="Enter your password" />

                <button type="button" @click="showPassword = !showPassword" aria-label="Toggle password visibility"
                    title="Show or hide password"
                    class="icon-button bg-white text-slate-500 hover:bg-white hover:text-indigo-600 dark:bg-white dark:text-slate-400 dark:hover:bg-white dark:hover:text-indigo-400 rounded focus:border-0 focus:outline-none focus:ring-0 focus-visible:border-0 focus-visible:outline-none focus-visible:ring-0"
                    style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); z-index: 10;">
                    <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>

                    <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="m3 3 18 18" />
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                        <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-3.1 3.9" />
                        <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6" />
                    </svg>
                </button>

            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mb-4">
            <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                <input id="remember_me" type="checkbox"
                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" name="remember">
                <span>{{ __('Remember me') }}</span>
            </label>
        </div>

        <div>
            <x-primary-button class="w-full min-h-14 rounded-full bg-[#005BFF] px-4 py-2 text-base font-medium hover:bg-[#004FE0]">
                {{ __('Login') }}
            </x-primary-button>
        </div>
        <x-input-error :messages="$errors->get('recaptcha_token')" class="mt-3" />
    </form>

    <div class="my-4 flex items-center gap-3 py-2">
        <span class="h-px flex-1 bg-slate-200"></span>
        <span class="text-xs font-medium text-slate-400">or</span>
        <span class="h-px flex-1 bg-slate-200"></span>
    </div>

    <div class="grid grid-cols-1 gap-3">
        {{-- Google Login --}}
        <a href="{{ route('google') }}"
            class="login-google-button">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 48 48" aria-hidden="true">
                <path fill="#EA4335"
                    d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5Z" />
                <path fill="#4285F4"
                    d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.76 7.18l7.73 6C44.42 37.98 46.98 31.86 46.98 24.55Z" />
                <path fill="#FBBC05"
                    d="M10.53 28.59a14.4 14.4 0 0 1 0-9.18l-7.98-6.19a24 24 0 0 0 0 21.56l7.98-6.19Z" />
                <path fill="#34A853"
                    d="M24 48c6.48 0 11.93-2.13 15.91-5.8l-7.73-6c-2.14 1.45-4.88 2.3-8.18 2.3-6.26 0-11.57-4.22-13.46-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48Z" />
            </svg>
            <span>Continue with Google</span>
        </a>
    </div>


    @if (Route::has('register'))
        <p class="mt-5 text-center text-sm text-slate-500">
            New to GarmentHub?
            <a href="{{ route('register') }}" class="font-medium text-slate-900 underline underline-offset-2 hover:text-[#005BFF]">Create an account</a>
        </p>
    @endif
</x-guest-layout>
