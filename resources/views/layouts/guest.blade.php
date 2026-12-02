<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GarmentHub') }} - Account</title>

    <script>
        (function() {
            const dark = localStorage.getItem('theme') === 'dark';
            document.documentElement.dataset.theme = dark ? 'dark' : 'light';
            document.documentElement.classList.toggle('dark', dark);
        }());
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="icon" type="image/png" href="{{ asset('rbac-logo.png') }}?v=1">
</head>

<body class="min-h-screen bg-[#f7f5f1] font-sans text-slate-900 antialiased">

    {{-- Theme Toggle --}}
    <button type="button"
        class="fixed right-4 top-4 z-50 flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:border-violet-200 hover:bg-violet-50 hover:text-violet-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200"
        x-data="{ dark: document.documentElement.dataset.theme === 'dark' }"
        @click="dark = !dark; document.documentElement.dataset.theme = dark ? 'dark' : 'light'; document.documentElement.classList.toggle('dark', dark); localStorage.setItem('theme', dark ? 'dark' : 'light')"
        :aria-label="dark ? 'Switch to light theme' : 'Switch to dark theme'">
        <x-icon name="sun" class="h-5 w-5" x-show="dark" />
        <x-icon name="moon" class="h-5 w-5" x-show="!dark" />
    </button>

    <main class="grid min-h-screen lg:grid-cols-[minmax(0,0.78fr)_minmax(28rem,1.22fr)]">

        {{-- Left Branding Panel --}}
        <section
            class="relative hidden overflow-hidden bg-[#24143f] p-10 text-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col lg:justify-between xl:p-14">

            {{-- Decorative Background --}}
            <div
                class="pointer-events-none absolute -right-36 -top-32 h-[28rem] w-[28rem] rounded-full border border-white/[0.07]">
            </div>
            <div
                class="pointer-events-none absolute -right-20 -top-16 h-[22rem] w-[22rem] rounded-full border border-white/[0.09]">
            </div>
            <div
                class="pointer-events-none absolute -bottom-40 -left-32 h-[28rem] w-[28rem] rounded-full bg-violet-500/10 blur-3xl">
            </div>

            {{-- Brand --}}
            <a href="{{ route('home') }}" class="relative z-10 inline-flex w-fit items-center gap-3">
                <span
                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-500 text-white shadow-lg shadow-violet-950/20">
                    <x-icon name="layers" class="h-5 w-5" />
                </span>

                <span class="text-base font-bold tracking-wide">
                    {{ config('app.name', 'GarmentHub') }}
                </span>
            </a>

            {{-- Main Message --}}
            <div class="relative z-10 max-w-xl">
                <p class="mb-4 text-xs font-semibold uppercase tracking-[0.2em] text-violet-300">
                    Garment Business Management
                </p>

                <h1 class="text-4xl font-semibold leading-tight tracking-tight xl:text-5xl">
                    Manage your garment business.
                    <span class="text-violet-300">Move forward with confidence.</span>
                </h1>

                <p class="mt-6 max-w-md text-base leading-7 text-violet-100/70">
                    Connect with suppliers, manage materials, organize production,
                    and keep your garment business operations in one place.
                </p>

                {{-- Small Feature Highlights --}}
                <div class="mt-9 space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-violet-200">
                            <x-icon name="factory" class="h-4 w-4" />
                        </span>
                        <span class="text-sm text-violet-100/80">Garment manufacturing management</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-violet-200">
                            <x-icon name="package" class="h-4 w-4" />
                        </span>
                        <span class="text-sm text-violet-100/80">Inventory and material tracking</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-violet-200">
                            <x-icon name="handshake" class="h-4 w-4" />
                        </span>
                        <span class="text-sm text-violet-100/80">B2B supplier marketplace</span>
                    </div>
                </div>
            </div>

            <p class="relative z-10 text-xs text-violet-200/50">
                Secure access to your GarmentHub workspace
            </p>
        </section>

        {{-- Right Authentication Panel --}}
        <section class="flex min-h-screen flex-col items-center justify-center px-5 py-12 sm:px-8">

            {{-- Mobile Brand --}}
            <a href="{{ route('home') }}" class="mb-9 inline-flex items-center gap-2.5 lg:hidden">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-violet-700 text-white">
                    <x-icon name="layers" class="h-[18px] w-[18px]" />
                </span>

                <span class="text-base font-bold text-slate-900">
                    {{ config('app.name', 'GarmentHub') }}
                </span>
            </a>

            {{-- Form Content --}}
            <div class="mx-auto w-full {{ $maxWidth }}">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            <p class="mt-9 text-center text-xs text-slate-400">
                Protected access · {{ config('app.name', 'GarmentHub') }}
            </p>

            <a href="{{ route('home') }}"
                class="mt-3 text-xs font-medium text-violet-700 transition hover:text-violet-900">
                Back to GarmentHub Home
            </a>
        </section>
    </main>

    {{-- Google reCAPTCHA --}}
    @if (config('services.recaptcha.site_key'))
        <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>

        <script>
            document.addEventListener('submit', async function(event) {
                const form = event.target.closest('form[data-recaptcha-action]');

                if (!form) return;

                event.preventDefault();

                const button = form.querySelector('[type="submit"]');

                if (button) {
                    button.disabled = true;
                    button.setAttribute('aria-busy', 'true');
                }

                try {
                    const token = await grecaptcha.execute(
                        '{{ config('services.recaptcha.site_key') }}', {
                            action: form.dataset.recaptchaAction
                        }
                    );

                    const input = form.querySelector('[name="recaptcha_token"]');

                    if (input) {
                        input.value = token;
                    }

                    form.submit();

                } catch (error) {
                    if (button) {
                        button.disabled = false;
                        button.removeAttribute('aria-busy');
                    }

                    alert('Security verification could not start. Please try again.');
                }
            }, true);
        </script>
    @endif

</body>

</html>
