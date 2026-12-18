<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'GarmentHub | Garment Business Management')</title>

    <meta name="description"
        content="GarmentHub connects garment manufacturing, inventory management, business operations and B2B supplier marketplace in one platform.">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white font-sans text-slate-800 antialiased">

    {{-- PUBLIC NAVBAR --}}
    <header class="sticky top-0 z-50 border-b border-slate-100 bg-white/95 backdrop-blur-md">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">

            {{-- LOGO --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#51000E] text-white shadow-md shadow-[#51000E]/20">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 4l-4 3-4-3-5 3v13h14V7l-5-3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 4c0 2 1.8 3 4 3s4-1 4-3" />
                    </svg>
                </div>

                <div>
                    <span class="block text-xl font-extrabold tracking-tight text-slate-900">
                        Garment<span class="text-[#51000E]">Hub</span>
                    </span>
                    <span class="block text-[9px] font-semibold uppercase tracking-[0.2em] text-slate-400">
                        {{ __('Business Management Platform') }}
                    </span>
                </div>
            </a>

            {{-- DESKTOP NAVIGATION --}}
            <div class="hidden items-center gap-7 lg:flex">

                <a href="{{ route('home') }}"
                    class="text-sm font-semibold text-[#51000E] transition hover:text-[#51000E]">
                    {{ __('Home') }}
                </a>

                {{-- SUPPLIERS --}}
                <a href="{{ route('supplier.marketplace.public') }}"
                    class="text-sm font-medium text-slate-600 transition hover:text-[#51000E]">
                    {{ __('Suppliers') }}
                </a>

                {{-- MATERIALS --}}
                <a href="{{ route('materials.public') }}"
                    class="text-sm font-medium text-slate-600 transition hover:text-[#51000E]">
                    {{ __('Materials') }}
                </a>

                <a href="{{ route('home') }}#how-it-works"
                    class="text-sm font-medium text-slate-600 transition hover:text-[#51000E]">
                    {{ __('How It Works') }}
                </a>

                <a href="{{ route('home') }}#about"
                    class="text-sm font-medium text-slate-600 transition hover:text-[#51000E]">
                    {{ __('About') }}
                </a>

                <a href="{{ route('home') }}#contact"
                    class="text-sm font-medium text-slate-600 transition hover:text-[#51000E]">
                    {{ __('Contact') }}
                </a>
            </div>

            {{-- DESKTOP ACTIONS --}}
            <div class="hidden items-center gap-4 lg:flex">

                {{-- LANGUAGE SELECTOR --}}
                <form action="{{ route('language.switch') }}" method="GET">
                    <label for="language" class="sr-only">{{ __('Select Language') }}</label>

                    <div class="flex items-center gap-2 border-r border-slate-200 pr-4">
                        <svg class="h-4 w-4 text-[#51000E]" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18" />
                        </svg>

                        <select id="language" name="locale" onchange="this.form.submit()"
                            class="cursor-pointer border-0 bg-transparent py-1 pr-1 text-sm font-semibold text-slate-600 outline-none ring-0 focus:ring-0">

                            <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>
                                EN
                            </option>

                            <option value="my" {{ app()->getLocale() === 'my' ? 'selected' : '' }}>
                                MM
                            </option>
                        </select>
                    </div>
                </form>

                @auth
                    <div class="relative" x-data="{ userMenuOpen: false }">
                        <button type="button" @click="userMenuOpen = !userMenuOpen" @click.outside="userMenuOpen = false"
                            :aria-expanded="userMenuOpen" aria-label="{{ __('Open profile menu') }}"
                            class="flex items-center gap-2 rounded-lg p-1.5 text-left transition hover:bg-[#BDE0FF] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#BDE0FF]">
                            @if (auth()->user()->profileImage())
                                <img src="{{ route('profile.image', ['user' => auth()->user()]) }}" alt="" class="h-9 w-9 rounded-full object-cover ring-2 ring-[#BDE0FF]">
                            @else
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#BDE0FF] text-sm font-semibold text-[#51000E]">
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
                                class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm text-slate-700 transition hover:bg-[#BDE0FF] hover:text-[#51000E]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 21a7 7 0 0 1 14 0"/></svg>
                                {{ __('My profile') }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2.5 text-left text-sm text-slate-700 transition hover:bg-[#BDE0FF] hover:text-[#51000E]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                                    {{ __('Sign out') }}
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 transition hover:text-[#51000E]">
                        {{ __('Login') }}
                    </a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-[#51000E] px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-[#51000E]/20 transition hover:bg-[#51000E] hover:shadow-lg">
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
                            class="rounded-lg px-3 py-2.5 text-sm font-semibold text-[#51000E] hover:bg-[#BDE0FF]">
                            {{ __('Home') }}
                        </a>

                        <a href="{{ route('supplier.marketplace.public') }}"
                            class="rounded-lg px-3 py-2.5 text-sm text-slate-600 hover:bg-[#BDE0FF] hover:text-[#51000E]">
                            {{ __('Suppliers') }}
                        </a>

                        <a href="{{ route('materials.public') }}"
                            class="rounded-lg px-3 py-2.5 text-sm text-slate-600 hover:bg-[#BDE0FF] hover:text-[#51000E]">
                            {{ __('Materials') }}
                        </a>

                        <a href="{{ route('home') }}#how-it-works"
                            class="rounded-lg px-3 py-2.5 text-sm text-slate-600 hover:bg-[#BDE0FF] hover:text-[#51000E]">
                            {{ __('How It Works') }}
                        </a>

                        <a href="{{ route('home') }}#about"
                            class="rounded-lg px-3 py-2.5 text-sm text-slate-600 hover:bg-[#BDE0FF] hover:text-[#51000E]">
                            {{ __('About') }}
                        </a>

                        <a href="{{ route('home') }}#contact"
                            class="rounded-lg px-3 py-2.5 text-sm text-slate-600 hover:bg-[#BDE0FF] hover:text-[#51000E]">
                            {{ __('Contact') }}
                        </a>

                        {{-- MOBILE LANGUAGE SELECTOR --}}
                        <div class="my-2 border-t border-slate-100 pt-3">
                            <label for="mobile-language"
                                class="mb-2 block px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                {{ __('Language') }}
                            </label>

                            <form action="{{ route('language.switch') }}" method="GET">
                                <select id="mobile-language" name="locale" onchange="this.form.submit()"
                                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm font-semibold text-slate-700 outline-none focus:border-[#51000E] focus:ring-2 focus:ring-[#BDE0FF]">

                                    <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>
                                        English (EN)
                                    </option>

                                    <option value="my" {{ app()->getLocale() === 'my' ? 'selected' : '' }}>
                                        မြန်မာ (MM)
                                    </option>
                                </select>
                            </form>
                        </div>

                        <hr class="my-2 border-slate-100">

                        @auth
                            <div class="my-2 border-t border-slate-100 pt-3">
                                <div class="flex items-center gap-3 px-3 py-2">
                                    @if (auth()->user()->profileImage())
                                        <img src="{{ route('profile.image', ['user' => auth()->user()]) }}" alt="" class="h-10 w-10 rounded-full object-cover ring-2 ring-[#BDE0FF]">
                                    @else
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#BDE0FF] text-sm font-semibold text-[#51000E]">{{ strtoupper(substr(auth()->user()->name ?: auth()->user()->email, 0, 1)) }}</span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name ?: __('Account') }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                                    </div>
                                </div>
                                <a href="{{ \App\Support\AdminDashboardAccess::profileUrlFor(auth()->user()) }}" class="mt-1 block rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-[#BDE0FF] hover:text-[#51000E]">{{ __('My profile') }}</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full rounded-lg px-3 py-2.5 text-left text-sm font-semibold text-slate-700 hover:bg-[#BDE0FF] hover:text-[#51000E]">{{ __('Sign out') }}</button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-[#BDE0FF]">{{ __('Login') }}</a>
                            <a href="{{ route('register') }}" class="mt-1 rounded-lg bg-[#51000E] px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#51000E]">{{ __('Create an Account') }}</a>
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

    @unless (request()->routeIs('supplier.marketplace.public'))
    {{-- FOOTER --}}
    <footer class="bg-slate-950 text-slate-300">
        <div class="mx-auto max-w-7xl px-5 py-14 lg:px-8">

            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">

                <div class="lg:col-span-2">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#51000E] text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 4l-4 3-4-3-5 3v13h14V7l-5-3z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 4c0 2 1.8 3 4 3s4-1 4-3" />
                            </svg>
                        </div>

                        <span class="text-xl font-extrabold text-white">
                            Garment<span class="text-[#BDE0FF]">Hub</span>
                        </span>
                    </a>

                    <p class="mt-5 max-w-md text-sm leading-7 text-slate-400">
                        {{ __('A connected platform designed to simplify garment manufacturing, manage business operations and connect businesses with suppliers.') }}
                    </p>
                </div>

                <div>
                    <h3 class="mb-4 text-sm font-bold text-white">{{ __('Explore') }}</h3>

                    <ul class="space-y-3 text-sm text-slate-400">
                        <li><a href="{{ route('supplier.marketplace.public') }}"
                                class="hover:text-[#BDE0FF]">{{ __('Suppliers') }}</a></li>
                        <li><a href="{{ route('materials.public') }}"
                                class="hover:text-[#BDE0FF]">{{ __('Materials') }}</a></li>
                        <li><a href="{{ route('home') }}#how-it-works"
                                class="hover:text-[#BDE0FF]">{{ __('How It Works') }}</a></li>
                        <li><a href="{{ route('home') }}#about"
                                class="hover:text-[#BDE0FF]">{{ __('About Us') }}</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="mb-4 text-sm font-bold text-white">{{ __('Account') }}</h3>

                    <ul class="space-y-3 text-sm text-slate-400">
                        <li><a href="{{ route('login') }}" class="hover:text-[#BDE0FF]">{{ __('Login') }}</a>
                        </li>
                        <li><a href="{{ route('register') }}" class="hover:text-[#BDE0FF]">{{ __('Register') }}</a>
                        </li>
                        <li><a href="{{ route('home') }}#contact"
                                class="hover:text-[#BDE0FF]">{{ __('Contact') }}</a></li>
                    </ul>
                </div>

            </div>

            <div class="mt-12 border-t border-slate-800 pt-6 text-center text-xs text-slate-500">
                © {{ date('Y') }} GarmentHub. {{ __('All rights reserved.') }}
            </div>

        </div>
    </footer>
    @endunless

</body>

</html>
