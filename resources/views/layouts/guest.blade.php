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
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="icon" type="image/png" href="{{ asset('rbac-logo.png') }}?v=1">
</head>

<body class="min-h-screen bg-white font-sans text-slate-900 antialiased {{ request()->routeIs('login') ? 'login-page' : '' }} {{ request()->routeIs('register') ? 'register-page' : '' }}">

    <style>
        body {
            background: #fff;
        }

        .login-auth-frame,
        .register-auth-frame {
            width: min(100%, 1180px);
            height: min(740px, calc(100svh - 48px));
            min-height: 0;
            box-sizing: border-box;
            grid-template-rows: minmax(0, 1fr);
            border-radius: 28px;
            border-color: #e2e8f0;
            background: #f5f5f4;
            padding: 12px;
            gap: 12px;
        }

        .login-form-panel,
        .register-form-panel {
            height: 100%;
            min-height: 0;
            min-width: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-gutter: stable;
            justify-content: safe center;
            border-radius: 22px;
            background-color: #f5f5f4;
        }

        .register-auth-frame {
            height: auto;
            min-height: min(740px, calc(100svh - 48px));
            grid-template-rows: auto;
        }

        .register-form-panel {
            height: auto;
            overflow-y: visible;
            scrollbar-gutter: auto;
        }

        .login-form-wrap {
            max-width: 405px;
        }

        .register-form-wrap {
            max-width: 410px;
        }

        .login-brand-panel {
            padding: clamp(24px, 3vw, 40px);
            border-radius: 24px;
        }

        .register-brand-panel {
            background: #0c0d0e;
        }

        .login-brand-panel > img,
        .login-brand-panel > .login-brand-overlay {
            border-radius: inherit;
        }

        .login-brand-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgb(0 0 0 / 35%), rgb(0 0 0 / 20%) 42%, rgb(0 0 0 / 78%));
        }

        .login-brand-panel > a,
        .login-brand-panel > .login-brand-copy,
        .login-brand-panel > p {
            position: relative;
            z-index: 1;
        }

        .login-brand-panel > .login-brand-copy {
            max-width: 100%;
            margin-top: 50%;
        }

        .login-google-button {
            box-sizing: border-box;
            display: flex;
            width: 100%;
            min-height: 48px;
            height: 48px;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 0 16px;
            border: 1px solid #d7dce3;
            border-radius: 9999px;
            background-color: #fff;
            color: #1f2937;
            font-size: 14px;
            font-weight: 500;
            line-height: 1;
            text-decoration: none;
            transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease;
        }

        .login-google-button:hover {
            border-color: #b8c0cc;
            background-color: #f8fafc;
        }

        .login-google-button:focus-visible {
            outline: 2px solid #005bff;
            outline-offset: 2px;
        }

        .login-google-button svg {
            display: block;
            width: 18px;
            height: 18px;
            flex: 0 0 18px;
        }

        .auth-frame {
            min-height: calc(100svh - 24px);
        }

        @media (min-width: 640px) and (max-width: 1023px) {
            .auth-frame {
                min-height: calc(100svh - 40px);
            }
        }

        @media (min-width: 1024px) {
            .auth-frame {
                min-height: calc(100svh - 48px);
            }
        }

        @media (max-width: 1023px) {
            .login-auth-frame,
            .register-auth-frame {
                height: auto;
                min-height: 0;
                grid-template-rows: auto;
            }

            .login-form-panel,
            .register-form-panel {
                height: auto;
                overflow-y: visible;
                scrollbar-gutter: auto;
                justify-content: center;
            }
        }
    </style>

    {{-- Theme Toggle --}}
    @unless (request()->routeIs('login'))
    <button type="button"
        class="fixed right-4 top-4 z-50 flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200"
        x-data="{ dark: document.documentElement.dataset.theme === 'dark' }"
        @click="dark = !dark; document.documentElement.dataset.theme = dark ? 'dark' : 'light'; document.documentElement.classList.toggle('dark', dark); localStorage.setItem('theme', dark ? 'dark' : 'light')"
        :aria-label="dark ? 'Switch to light theme' : 'Switch to dark theme'">
        <x-icon name="sun" class="h-5 w-5" x-show="dark" />
        <x-icon name="moon" class="h-5 w-5" x-show="!dark" />
    </button>
    @endunless

    <main class="flex min-h-screen items-center justify-center p-3 sm:p-5 lg:p-6">
        <div @class([
            'grid w-full grid-cols-1 overflow-hidden border shadow-[0_18px_60px_rgba(15,23,42,.08)] lg:grid-cols-2',
            'login-auth-frame rounded-[28px] border-slate-200 bg-[#f5f5f4]' => request()->routeIs('login'),
            'register-auth-frame rounded-[28px] border-slate-200 bg-[#f5f5f4]' => request()->routeIs('register'),
            'auth-frame max-w-[1380px] gap-3 rounded-[32px] border-slate-200 bg-white p-3' => !request()->routeIs('login') && !request()->routeIs('register'),
        ])>

        {{-- Left Branding Panel --}}
        <section @class([
            'login-brand-panel relative flex min-h-[500px] flex-col justify-between overflow-hidden bg-slate-900 text-white lg:min-h-0',
            'register-brand-panel' => request()->routeIs('register'),
        ])>

            <img src="{{ asset('images/login_img.jpeg') }}" alt="" class="absolute inset-0 h-full w-full object-cover">
            <div class="login-brand-overlay"></div>

            {{-- Brand --}}
            <a href="{{ route('home') }}" class="relative z-10 inline-flex w-fit items-center gap-2.5">
                <img src="{{ asset('images/logo.png') }}" alt="" class="h-10 w-10 shrink-0 rounded-lg object-contain">
                <span class="text-xl font-extrabold tracking-tight text-white">
                    Garment<span class="text-[#BDE0FF]">Hub</span>
                </span>
            </a>

            {{-- Main Message --}}
            <div class="login-brand-copy">
                @if (request()->routeIs('register'))
                    <h1 class="max-w-md text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">
                        Start manufacturing with GarmentHub.
                    </h1>
                    <ul class="mt-6 space-y-3 text-sm text-white/75">
                        <li class="flex items-center gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#005BFF] text-white">✓</span>
                            All clothing types, one partner
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#005BFF] text-white">✓</span>
                            Free sample consultation
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#005BFF] text-white">✓</span>
                            Order tracking dashboard
                        </li>
                    </ul>
                @else
                <div class="mb-8 w-fit rounded-2xl border border-white/30 bg-white/15 px-5 py-4 shadow-lg backdrop-blur-md">
                    <p class="text-2xl font-semibold tracking-tight">Since 1998</p>
                    <p class="mt-1 text-sm text-white/75">Every type of clothing, made right.</p>
                </div>

                <h1 class="text-3xl font-semibold leading-tight tracking-tight sm:text-4xl xl:text-[2.65rem]">
                    Welcome back to your production hub.
                </h1>
                <p class="mt-4 max-w-md text-sm leading-6 text-white/75 sm:text-base">
                    Track orders, approve samples and manage your garment business in one place.
                </p>
                @endif
            </div>

            @unless (request()->routeIs('register'))
            <p class="relative z-10 mt-8 text-xs text-white/65">
                Secure access to your GarmentHub workspace
            </p>
            @endunless
        </section>

        {{-- Right Authentication Panel --}}
        <section @class([
            'flex min-h-[560px] flex-col items-center justify-center px-6 sm:px-10 lg:px-12 xl:px-16',
            'py-5' => request()->routeIs('register'),
            'py-10' => !request()->routeIs('register'),
            'login-form-panel' => request()->routeIs('login'),
            'register-form-panel' => request()->routeIs('register'),
            'rounded-[24px]' => !request()->routeIs('login') && !request()->routeIs('register'),
        ])>

            {{-- Form Content --}}
            <div @class([
                'mx-auto w-full',
                'login-form-wrap' => request()->routeIs('login'),
                'register-form-wrap' => request()->routeIs('register'),
                'max-w-md' => !request()->routeIs('login') && !request()->routeIs('register'),
            ])>
                {{ $slot }}
            </div>

            @unless (request()->routeIs('login') || request()->routeIs('register'))
                {{-- Footer --}}
                <p class="mt-9 text-center text-xs text-slate-400">
                    Protected access · {{ config('app.name', 'GarmentHub') }}
                </p>

                <a href="{{ route('home') }}"
                    class="mt-3 text-xs font-medium text-blue-700 transition hover:text-blue-900">
                    Back to GarmentHub Home
                </a>
            @endunless
        </section>
        </div>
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
