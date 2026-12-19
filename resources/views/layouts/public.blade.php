<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ request()->routeIs('home', 'supplier.marketplace.public', 'materials.public') ? 'public-no-smooth-scroll' : '' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'GarmentHub | Garment Business Management')</title>

    <meta name="description"
        content="GarmentHub connects garment manufacturing, inventory management, business operations and B2B supplier marketplace in one platform.">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html.public-no-smooth-scroll {
            scroll-behavior: auto !important;
        }

        body.public-home-nav #public-navbar {
            position: fixed;
            inset: 0 0 auto;
            padding: 16px clamp(18px, 3.5vw, 64px) 0;
            border: 0;
            background: transparent;
            backdrop-filter: none;
            transition: padding .25s ease, transform .3s ease;
            will-change: transform;
        }

        body.public-home-nav #public-navbar.is-hidden {
            transform: translateY(-110%);
        }

        body.public-home-nav {
            background: #f5f5f4;
        }

        body.public-content-page > main {
            padding-top: 84px;
        }

        body.public-home-nav #public-navbar nav {
            width: 100%;
            min-height: 70px;
            padding: 10px clamp(16px, 2vw, 30px);
            border: 1px solid rgba(255, 255, 255, .3);
            border-radius: 999px;
            background: rgba(255, 255, 255, .15);
            box-shadow: 0 12px 34px rgba(0, 0, 0, .12);
            backdrop-filter: blur(18px);
            transition: background-color .25s ease, border-color .25s ease, box-shadow .25s ease;
        }

        body.public-home-nav #public-navbar.is-scrolled {
            padding-top: 10px;
        }

        body.public-home-nav #public-navbar.is-scrolled nav {
            border-color: rgba(15, 23, 42, .1);
            background: rgba(255, 255, 255, .82);
            box-shadow: 0 8px 24px rgba(15, 23, 42, .1);
        }

        body.public-home-nav #public-navbar:not(.is-scrolled) nav > a span,
        body.public-home-nav #public-navbar:not(.is-scrolled) nav > div:first-of-type > a,
        body.public-home-nav #public-navbar:not(.is-scrolled) nav > div:nth-of-type(2) > a.text-slate-700,
        body.public-home-nav #public-navbar:not(.is-scrolled) nav > div:nth-of-type(2) > div > button {
            color: #fff;
        }

        body.public-home-nav #public-navbar.is-scrolled nav > a span,
        body.public-home-nav #public-navbar.is-scrolled nav > div:first-of-type > a,
        body.public-home-nav #public-navbar.is-scrolled nav > div:nth-of-type(2) > a.text-slate-700,
        body.public-home-nav #public-navbar.is-scrolled nav > div:nth-of-type(2) > div > button {
            color: #000;
        }

        body.public-home-nav #public-navbar nav > details > summary {
            border-color: #005BFF;
            background: #005BFF;
            color: #fff;
        }

        .gh-material-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            padding: 8px 8px 14px;
            border: 1px solid rgba(15, 23, 42, .06);
            border-radius: 24px;
            background: #fff;
            box-shadow: 0 8px 22px rgba(15, 23, 42, .06);
            color: inherit;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .gh-material-card:hover {
            transform: translateY(-5px);
            border-color: rgba(0, 91, 255, .18);
            box-shadow: 0 18px 36px rgba(15, 23, 42, .13);
        }

        .gh-material-image-wrap {
            overflow: hidden;
            aspect-ratio: 1.72 / 1;
            border-radius: 18px;
            background: repeating-linear-gradient(0deg, #e8e4db 0 5px, #f7f5ef 5px 10px);
        }

        .gh-material-image-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s ease;
        }

        .gh-material-card:hover img {
            transform: scale(1.04);
        }

        .gh-material-info {
            padding: 16px 8px 0;
        }

        .gh-material-info h3 {
            margin: 0;
            color: #111827;
            font-size: 16px;
            font-weight: 600;
        }

        .gh-material-info p {
            margin: 5px 0 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.55;
        }

        .gh-material-details {
            display: grid;
            gap: 9px;
            margin-top: 17px;
            color: #111827;
            font-size: 12px;
        }

        .gh-material-detail {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
        }

        .gh-material-detail span:first-child {
            color: #94a3b8;
        }

        .gh-material-detail span:last-child {
            text-align: right;
        }

        .gh-material-rfq {
            display: flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin: 18px 8px 0;
            padding: 10px 8px;
            border-radius: 12px;
            background: #005BFF;
            color: #fff !important;
            font-size: 13px;
            font-weight: 600;
            transition: background .2s ease, transform .2s ease;
        }

        .gh-material-rfq:hover {
            transform: translateY(-1px);
            background: #0047CC;
            color: #fff !important;
        }

        .gh-material-rfq span {
            color: #fff !important;
        }

        .public-footer {
            border-top: 1px solid rgba(15, 23, 42, .08);
            background: #f5f5f4;
            color: #64748b;
        }

        .public-footer-inner {
            display: grid;
            width: min(100%, 1440px);
            grid-template-columns: 1fr 1fr 1fr;
            align-items: center;
            gap: 16px;
            margin: 0 auto;
            padding: 24px clamp(18px, 3.5vw, 64px);
            font-size: 12px;
        }

        .public-footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            color: #111827;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .public-footer-brand img {
            width: 28px;
            height: 28px;
            object-fit: contain;
        }

        .public-footer-copy {
            margin: 0;
            text-align: center;
        }

        .public-footer-links {
            display: flex;
            justify-content: flex-end;
            gap: 20px;
        }

        .public-footer-links a {
            color: #64748b;
            text-decoration: none;
            transition: color .2s ease;
        }

        .public-footer-links a:hover {
            color: #005BFF;
        }

        @media (max-width: 640px) {
            .public-footer-inner {
                grid-template-columns: 1fr;
                justify-items: center;
                padding-top: 22px;
                padding-bottom: 22px;
            }

            .public-footer-links {
                justify-content: center;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-white font-sans text-slate-800 antialiased {{ request()->routeIs('supplier.marketplace.public', 'materials.public') ? 'public-home-nav public-content-page' : '' }}">

    {{-- PUBLIC NAVBAR --}}
    <header id="public-navbar" class="sticky top-0 z-50 border-b border-slate-100 bg-white/95 backdrop-blur-md {{ request()->routeIs('supplier.marketplace.public', 'materials.public') ? 'is-scrolled' : '' }}">
        <nav class="mx-auto flex max-w-[1440px] items-center justify-between px-5 py-5 lg:px-8 lg:py-6">

            {{-- LOGO --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo.png') }}" alt="" class="h-10 w-10 shrink-0 rounded-lg object-contain">

                <div>
                    <span class="block text-xl font-extrabold tracking-tight text-slate-900">
                        Garment<span class="text-[#005BFF]">Hub</span>
                    </span>
                    {{-- <span class="block text-[9px] font-semibold uppercase tracking-[0.2em] text-slate-400">
                        {{ __('Business Management Platform') }}
                    </span> --}}
                </div>
            </a>

            {{-- DESKTOP NAVIGATION --}}
            <div class="hidden items-center gap-7 lg:flex">

                <a href="{{ route('home') }}"
                    class="text-sm font-semibold text-[#005BFF] transition hover:text-[#005BFF]">
                    {{ __('Home') }}
                </a>

                {{-- SUPPLIERS --}}
                <a href="{{ route('home') }}#suppliers-title"
                    class="text-sm font-medium text-slate-600 transition hover:text-[#005BFF]">
                    {{ __('Suppliers') }}
                </a>

                {{-- MATERIALS --}}
                <a href="{{ route('home') }}#materials-title"
                    class="text-sm font-medium text-slate-600 transition hover:text-[#005BFF]">
                    {{ __('Materials') }}
                </a>

                <a href="{{ route('home') }}#how-it-works"
                    class="text-sm font-medium text-slate-600 transition hover:text-[#005BFF]">
                    {{ __('How It Works') }}
                </a>

                <a href="{{ route('home') }}#about"
                    class="text-sm font-medium text-slate-600 transition hover:text-[#005BFF]">
                    {{ __('About') }}
                </a>

                <a href="{{ route('home') }}#contact"
                    class="text-sm font-medium text-slate-600 transition hover:text-[#005BFF]">
                    {{ __('Contact') }}
                </a>
            </div>

            {{-- DESKTOP ACTIONS --}}
            <div class="hidden items-center gap-4 lg:flex">

                @auth
                    <div class="relative" x-data="{ userMenuOpen: false }">
                        <button type="button" @click="userMenuOpen = !userMenuOpen" @click.outside="userMenuOpen = false"
                            :aria-expanded="userMenuOpen" aria-label="{{ __('Open profile menu') }}"
                            class="flex items-center gap-2 rounded-lg p-1.5 text-left transition hover:bg-[#BDE0FF] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#BDE0FF]">
                            @if (auth()->user()->profileImage())
                                <img src="{{ route('profile.image', ['user' => auth()->user()]) }}" alt="" class="h-9 w-9 rounded-full object-cover ring-2 ring-[#BDE0FF]">
                            @else
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#BDE0FF] text-sm font-semibold text-[#005BFF]">
                                    {{ strtoupper(substr(auth()->user()->name ?: auth()->user()->email, 0, 1)) }}
                                </span>
                            @endif
                            <span class="max-w-36 truncate text-sm font-semibold text-slate-700">{{ auth()->user()->name ?: auth()->user()->email }}</span>
                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                        </button>
                        <div x-cloak x-show="userMenuOpen" x-transition.origin.top.right
                            class="absolute right-0 z-50 mt-2 w-64 rounded-xl border border-slate-100 bg-white p-1.5 shadow-xl shadow-slate-900/10">
                            <div class="border-b border-slate-100 px-3 py-2">
                                <p class="truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name ?: __('Account') }}</p>
                                <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ \App\Support\AdminDashboardAccess::profileUrlFor(auth()->user()) }}"
                                class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm text-slate-700 transition hover:bg-[#BDE0FF] hover:text-[#005BFF]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 21a7 7 0 0 1 14 0"/></svg>
                                {{ __('My profile') }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2.5 text-left text-sm text-slate-700 transition hover:bg-[#BDE0FF] hover:text-[#005BFF]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                                    {{ __('Sign out') }}
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 transition hover:text-[#005BFF]">
                        {{ __('Login') }}
                    </a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-[#005BFF] px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/20 transition hover:bg-[#0047CC] hover:shadow-lg">
                        {{ __('Get Started') }}
                    </a>
                @endauth
            </div>

            {{-- MOBILE MENU --}}
            <details class="group relative lg:hidden">
                <summary
                    class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-lg border border-slate-200 text-slate-700 transition hover:bg-[#BDE0FF]">
                    <svg class="h-6 w-6 group-open:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>

                    <svg class="hidden h-6 w-6 group-open:block" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" />
                    </svg>
                </summary>

                <div
                    class="absolute right-0 top-14 max-h-[80vh] w-72 overflow-y-auto rounded-xl border border-slate-100 bg-white p-4 shadow-xl">

                    <div class="flex flex-col gap-1">

                        <a href="{{ route('home') }}"
                            class="rounded-lg px-3 py-2.5 text-sm font-semibold text-[#005BFF] hover:bg-[#BDE0FF]">
                            {{ __('Home') }}
                        </a>

                        <a href="{{ route('home') }}#suppliers-title"
                            class="rounded-lg px-3 py-2.5 text-sm text-slate-600 hover:bg-[#BDE0FF] hover:text-[#005BFF]">
                            {{ __('Suppliers') }}
                        </a>

                        <a href="{{ route('home') }}#materials-title"
                            class="rounded-lg px-3 py-2.5 text-sm text-slate-600 hover:bg-[#BDE0FF] hover:text-[#005BFF]">
                            {{ __('Materials') }}
                        </a>

                        <a href="{{ route('home') }}#how-it-works"
                            class="rounded-lg px-3 py-2.5 text-sm text-slate-600 hover:bg-[#BDE0FF] hover:text-[#005BFF]">
                            {{ __('How It Works') }}
                        </a>

                        <a href="{{ route('home') }}#about"
                            class="rounded-lg px-3 py-2.5 text-sm text-slate-600 hover:bg-[#BDE0FF] hover:text-[#005BFF]">
                            {{ __('About') }}
                        </a>

                        <a href="{{ route('home') }}#contact"
                            class="rounded-lg px-3 py-2.5 text-sm text-slate-600 hover:bg-[#BDE0FF] hover:text-[#005BFF]">
                            {{ __('Contact') }}
                        </a>

                        <hr class="my-2 border-slate-100">

                        @auth
                            <div class="my-2 border-t border-slate-100 pt-3">
                                <div class="flex items-center gap-3 px-3 py-2">
                                    @if (auth()->user()->profileImage())
                                        <img src="{{ route('profile.image', ['user' => auth()->user()]) }}" alt="" class="h-10 w-10 rounded-full object-cover ring-2 ring-[#BDE0FF]">
                                    @else
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#BDE0FF] text-sm font-semibold text-[#005BFF]">{{ strtoupper(substr(auth()->user()->name ?: auth()->user()->email, 0, 1)) }}</span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name ?: __('Account') }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                                    </div>
                                </div>
                                <a href="{{ \App\Support\AdminDashboardAccess::profileUrlFor(auth()->user()) }}" class="mt-1 block rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-[#BDE0FF] hover:text-[#005BFF]">{{ __('My profile') }}</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full rounded-lg px-3 py-2.5 text-left text-sm font-semibold text-slate-700 hover:bg-[#BDE0FF] hover:text-[#005BFF]">{{ __('Sign out') }}</button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-[#BDE0FF]">{{ __('Login') }}</a>
                            <a href="{{ route('register') }}" class="mt-1 rounded-lg bg-[#005BFF] px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#0047CC]">{{ __('Create an Account') }}</a>
                        @endauth
                    </div>
                </div>
            </details>

        </nav>
    </header>

    {{-- PAGE CONTENT --}}
    <main>
        @yield('content')
    </main>

    <script>
        (() => {
            const header = document.getElementById('public-navbar');
            if (!header) return;

            const isHome = Boolean(document.getElementById('gh-home'));
            const isPublicListingPage = document.body.classList.contains('public-content-page');
            if (!isHome && !isPublicListingPage) return;

            if (isHome) document.body.classList.add('public-home-nav');
            if (!isHome) header.classList.add('is-scrolled');
            let previousScrollY = window.scrollY;
            const updateHeader = () => {
                const currentScrollY = window.scrollY;
                const scrollDelta = currentScrollY - previousScrollY;

                header.classList.toggle('is-scrolled', !isHome || currentScrollY > 12);

                if (currentScrollY <= 12) {
                    header.classList.remove('is-hidden');
                    previousScrollY = currentScrollY;
                } else if (scrollDelta > 6) {
                    header.classList.add('is-hidden');
                    previousScrollY = currentScrollY;
                } else if (scrollDelta < -6) {
                    header.classList.remove('is-hidden');
                    previousScrollY = currentScrollY;
                }
            };
            updateHeader();
            window.addEventListener('scroll', updateHeader, { passive: true });
        })();
    </script>

    @unless (request()->routeIs('supplier.marketplace.public'))
    {{-- FOOTER --}}
        <footer class="public-footer">
        <div class="public-footer-inner">
            <a href="{{ route('home') }}" class="public-footer-brand">
                <img src="{{ asset('images/logo.png') }}" alt="">
                <span>GarmentHub</span>
            </a>
            <p class="public-footer-copy">&copy; {{ date('Y') }} GarmentHub. {{ __('All rights reserved.') }}</p>
            <nav class="public-footer-links" aria-label="{{ __('Account links') }}">
                <a href="{{ route('login') }}">{{ __('Login') }}</a>
                <a href="{{ route('register') }}">{{ __('Register') }}</a>
            </nav>
        </div>
    </footer>
    @endunless

</body>

</html>
