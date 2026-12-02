@extends('layouts.public')

@section('title', __('GarmentHub | Garment business, in good order'))

@section('content')

    {{-- ==========================================
        1. LANDING PAGE DATA
        Store the information used throughout the page.
    ========================================== --}}

    @php

        // Main features of GarmentHub
        $features = [
            [
                'title' => __('Supplier discovery'),
                'description' => __('Find suppliers and review their profiles.'),
            ],
            [
                'title' => __('Material information'),
                'description' => __('Browse fabrics, accessories and specifications.'),
            ],
            [
                'title' => __('Production'),
                'description' => __('Organize production and monitor progress.'),
            ],
            [
                'title' => __('Business records'),
                'description' => __('Keep sales, expenses and wages in one place.'),
            ],
        ];

        // Supplier marketplace information
        $supplierCards = [
            [
                'category' => __('Profiles'),
                'title' => __('Discover suppliers'),
                'description' => __('View public supplier information and their material offerings.'),
            ],
            [
                'category' => __('Directory'),
                'title' => __('Browse by category'),
                'description' => __('Find suppliers by the materials and products they provide.'),
            ],
            [
                'category' => __('Procurement'),
                'title' => __('Request a quote'),
                'description' => __('Sign in when you are ready to submit a Request for Quotation.'),
            ],
        ];

        // Material categories and their images
        $materials = [
            [
                'title' => __('Fabrics'),
                'description' => __('Fabric types, textures, colors and specifications.'),
                'category' => 'fabrics',
                'image' =>
                    'https://images.unsplash.com/photo-1528459801416-a9e53bbf4e17?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'title' => __('Accessories'),
                'description' => __('Buttons, zippers, labels and essential items.'),
                'category' => 'accessories',
                'image' =>
                    'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'title' => __('Trims & other'),
                'description' => __('Threads, elastic, ribbons and more.'),
                'category' => 'trims',
                'image' =>
                    'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=800&q=80',
            ],
        ];

        // GarmentHub workflow steps
        $workflowSteps = [
            [
                'title' => __('Discover'),
                'description' => __('Browse public supplier profiles and material listings without an account.'),
            ],
            [
                'title' => __('Request & purchase'),
                'description' => __('Submit RFQs, receive quotations and create purchase orders.'),
            ],
            [
                'title' => __('Manage operations'),
                'description' => __('Record received materials, manage inventory and plan production.'),
            ],
            [
                'title' => __('Track the business'),
                'description' => __('Follow sales, expenses, wages and reports from one dashboard.'),
            ],
        ];

    @endphp

    <div class="font-sans text-slate-900 antialiased">

        {{-- ==========================================
            2. HERO SECTION
            Main landing page banner.
        ========================================== --}}

        <section class="relative isolate overflow-hidden bg-violet-950 text-white">

            {{-- Background image --}}
            <img src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?auto=format&fit=crop&w=1920&q=80"
                alt="" aria-hidden="true" class="absolute inset-0 -z-20 h-full w-full object-cover opacity-25">

            {{-- Dark overlay --}}
            <div class="absolute inset-0 -z-10 bg-gradient-to-br from-violet-950 via-violet-950/90 to-purple-900/80"></div>

            {{-- Background decoration --}}
            <div class="absolute -left-32 top-20 -z-10 h-96 w-96 rounded-full bg-violet-600/30 blur-3xl"></div>

            <div class="absolute -right-20 bottom-0 -z-10 h-80 w-80 rounded-full bg-fuchsia-500/20 blur-3xl"></div>

            {{-- Decorative dot pattern --}}
            <div class="absolute inset-0 -z-10 opacity-[0.07]"
                style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 28px 28px;">
            </div>

            {{-- Hero content --}}
            <div class="mx-auto grid max-w-6xl items-center gap-16 px-6 py-24 sm:py-32 lg:grid-cols-[1.1fr_1fr]">

                {{-- Left side: Text and buttons --}}
                <div>

                    {{-- Small label --}}
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-1.5 text-xs font-medium backdrop-blur">

                        <span class="relative flex h-2 w-2">
                            <span
                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-violet-300 opacity-75"></span>
                            <span class="relative h-2 w-2 rounded-full bg-violet-300"></span>
                        </span>

                        {{ __('Garment business management platform') }}

                    </span>

                    {{-- Main heading --}}
                    <h1 class="mt-8 text-5xl font-semibold leading-[1.02] tracking-tight sm:text-7xl">

                        {{ __('Better work.') }}

                        <br>

                        <span
                            class="bg-gradient-to-r from-violet-300 via-fuchsia-300 to-violet-200 bg-clip-text text-transparent italic">
                            {{ __('Made together.') }}
                        </span>

                    </h1>

                    {{-- Introduction --}}
                    <p class="mt-8 max-w-xl text-lg leading-8 text-violet-100/80">
                        {{ __('Manage production, inventory, sales and records — and discover trusted suppliers and materials — in one connected platform.') }}
                    </p>

                    {{-- Hero buttons --}}
                    <div class="mt-10 flex flex-wrap gap-3">

                        {{-- Register button --}}
                        <a href="{{ route('register') }}"
                            class="group inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-semibold text-violet-900 shadow-lg shadow-violet-950/50 transition hover:-translate-y-0.5">
                            {{ __('Get started') }}

                            <span class="transition group-hover:translate-x-1">→</span>
                        </a>

                        {{-- Supplier section button --}}
                        <a href="#suppliers"
                            class="rounded-full border border-white/25 px-7 py-3.5 text-sm font-semibold transition hover:bg-white/10">
                            {{ __('Explore suppliers') }}
                        </a>
                        {{-- Admin Dashboard Button --}}
                        <a href="{{ route('owner.dashboard') }}"
                            class="group inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-semibold text-violet-900 shadow-lg shadow-violet-950/50 transition hover:-translate-y-0.5">

                            {{ __('Admin Dashboard') }}

                            <span class="transition group-hover:translate-x-1">→</span>

                        </a>
                    </div>

                    {{-- Statistics --}}
                    <div class="mt-12 flex flex-wrap gap-10 border-t border-white/10 pt-8">

                        <div>
                            <p class="text-3xl font-semibold">500+</p>
                            <p class="mt-1 text-xs uppercase tracking-wider text-violet-200/70">
                                {{ __('Suppliers') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-3xl font-semibold">2,000+</p>
                            <p class="mt-1 text-xs uppercase tracking-wider text-violet-200/70">
                                {{ __('Materials') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-3xl font-semibold">1</p>
                            <p class="mt-1 text-xs uppercase tracking-wider text-violet-200/70">
                                {{ __('Connected platform') }}
                            </p>
                        </div>

                    </div>

                </div>

                {{-- Right side: Image collage --}}
                <div class="relative hidden h-[520px] lg:block">

                    {{-- Clothing image --}}
                    <img src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?auto=format&fit=crop&w=900&q=80"
                        alt="{{ __('Clothing rack') }}"
                        class="absolute right-0 top-0 h-[400px] w-[300px] rotate-2 rounded-3xl object-cover shadow-2xl ring-1 ring-white/10">

                    {{-- Fabric image --}}
                    <img src="https://images.unsplash.com/photo-1528459801416-a9e53bbf4e17?auto=format&fit=crop&w=700&q=80"
                        alt="{{ __('Fabric rolls') }}"
                        class="absolute bottom-0 left-4 h-[280px] w-[240px] -rotate-3 rounded-3xl object-cover shadow-2xl ring-4 ring-violet-950">

                    {{-- Production progress card --}}
                    <div
                        class="absolute left-0 top-16 w-56 rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-md">

                        <p class="text-xs text-violet-200">
                            {{ __('Production order') }}
                        </p>

                        <p class="mt-1 font-semibold">
                            {{ __('Cotton shirts · 1,200 pcs') }}
                        </p>

                        <div class="mt-3 h-1.5 rounded-full bg-white/15">
                            <div class="h-1.5 w-3/4 rounded-full bg-gradient-to-r from-violet-300 to-fuchsia-300"></div>
                        </div>

                        <p class="mt-2 text-xs text-violet-200/80">
                            {{ __('75% complete') }}
                        </p>

                    </div>

                    {{-- Quotation notification card --}}
                    <div
                        class="absolute bottom-12 right-2 flex items-center gap-3 rounded-2xl bg-white p-4 text-slate-900 shadow-2xl">

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-violet-800">
                            ✓
                        </div>

                        <div>
                            <p class="text-sm font-semibold">
                                {{ __('Quotation received') }}
                            </p>

                            <p class="text-xs text-slate-500">
                                {{ __('Denim fabric · 3 suppliers') }}
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </section>

        {{-- ==========================================
            3. FEATURES SECTION
            Display the main features of GarmentHub.
        ========================================== --}}

        <section class="border-y border-violet-100 bg-white">

            <div
                class="mx-auto grid max-w-6xl divide-y divide-violet-100 px-6 sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x">

                @foreach ($features as $feature)
                    <div class="py-8 lg:px-6 lg:first:pl-0">

                        <h3 class="font-medium">
                            {{ $feature['title'] }}
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            {{ $feature['description'] }}
                        </p>

                    </div>
                @endforeach

            </div>

        </section>

        {{-- ==========================================
            4. SUPPLIER MARKETPLACE
            Search and discover suppliers.
        ========================================== --}}

        <section id="suppliers" class="scroll-mt-16 bg-white">

            <div class="mx-auto max-w-6xl px-6 py-24">

                {{-- Section heading --}}
                <div class="max-w-2xl">

                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-violet-700">
                        {{ __('Supplier marketplace') }}
                    </p>

                    <h2 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">
                        {{ __('Find suppliers for your garment business.') }}
                    </h2>

                    <p class="mt-4 leading-7 text-slate-500">
                        {{ __('Review supplier profiles, explore their materials and compare information before you start procurement.') }}
                    </p>

                </div>

                {{-- Supplier search form --}}
                <form action="{{ url('/suppliers') }}" method="GET" class="mt-10 flex max-w-xl gap-2">

                    <label for="supplier-search" class="sr-only">
                        {{ __('Search suppliers') }}
                    </label>

                    <input id="supplier-search" type="search" name="q" value="{{ request('q') }}"
                        placeholder="{{ __('Supplier name or keyword') }}"
                        class="h-11 flex-1 rounded-md border border-violet-100 bg-white px-4 text-sm outline-none focus:border-violet-700 focus:ring-2 focus:ring-violet-100">

                    <button type="submit"
                        class="h-11 rounded-md bg-violet-800 px-5 text-sm font-medium text-white hover:bg-violet-900">
                        {{ __('Search') }}
                    </button>

                </form>

                {{-- Supplier information cards --}}
                <div
                    class="mt-16 grid gap-px overflow-hidden rounded-md border border-violet-100 bg-violet-100 md:grid-cols-3">

                    @foreach ($supplierCards as $supplier)
                        <div class="bg-white p-8">

                            <p class="text-xs text-slate-500">
                                {{ $supplier['category'] }}
                            </p>

                            <h3 class="mt-3 text-lg font-medium">
                                {{ $supplier['title'] }}
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-500">
                                {{ $supplier['description'] }}
                            </p>

                        </div>
                    @endforeach

                </div>

                {{-- Browse all suppliers --}}
                <a href="{{ url('/suppliers') }}"
                    class="mt-10 inline-flex items-center gap-2 text-sm font-medium hover:underline">
                    {{ __('Browse all suppliers') }}

                    <span>→</span>
                </a>

            </div>

        </section>

        {{-- ==========================================
            5. MATERIAL DIRECTORY
            Display fabric and material categories.
        ========================================== --}}

        <section id="materials" class="scroll-mt-16 bg-violet-50">

            <div class="mx-auto max-w-6xl px-6 py-24">

                {{-- Section heading --}}
                <div class="max-w-2xl">

                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-violet-700">
                        {{ __('Material directory') }}
                    </p>

                    <h2 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">
                        {{ __('The materials your business needs.') }}
                    </h2>

                    <p class="mt-4 leading-7 text-slate-500">
                        {{ __('Fabrics, accessories, trims and raw materials, with specifications and supplier details.') }}
                    </p>

                </div>

                {{-- Material search form --}}
                <form action="{{ url('/materials') }}" method="GET" class="mt-10 flex max-w-xl gap-2">

                    <label for="material-search" class="sr-only">
                        {{ __('Search materials') }}
                    </label>

                    <input id="material-search" type="search" name="q" value="{{ request('q') }}"
                        placeholder="{{ __('Material name or keyword') }}"
                        class="h-11 flex-1 rounded-md border border-violet-100 bg-white px-4 text-sm outline-none focus:border-violet-700 focus:ring-2 focus:ring-violet-100">

                    <button type="submit"
                        class="h-11 rounded-md bg-violet-800 px-5 text-sm font-medium text-white hover:bg-violet-900">
                        {{ __('Search') }}
                    </button>

                </form>

                {{-- Material category cards --}}
                <div class="mt-16 grid gap-8 md:grid-cols-3">

                    @foreach ($materials as $material)
                        <a href="{{ url('/materials') }}?category={{ $material['category'] }}" class="group block">

                            {{-- Material image --}}
                            <div class="overflow-hidden rounded-md">

                                <img src="{{ $material['image'] }}" alt="{{ $material['title'] }}" loading="lazy"
                                    class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-[1.03]">

                            </div>

                            {{-- Material title --}}
                            <h3 class="mt-5 flex items-center justify-between font-medium">

                                {{ $material['title'] }}

                                <span class="transition group-hover:translate-x-1">
                                    →
                                </span>

                            </h3>

                            {{-- Material description --}}
                            <p class="mt-1 text-sm text-slate-500">
                                {{ $material['description'] }}
                            </p>

                        </a>
                    @endforeach

                </div>

            </div>

        </section>

        {{-- ==========================================
            6. HOW IT WORKS
            Explain the GarmentHub workflow.
        ========================================== --}}

        <section id="how-it-works" class="scroll-mt-16 bg-white">

            <div class="mx-auto max-w-6xl px-6 py-24">

                {{-- Section heading --}}
                <div class="max-w-2xl">

                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-violet-700">
                        {{ __('How it works') }}
                    </p>

                    <h2 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">
                        {{ __('From sourcing to production.') }}
                    </h2>

                    <p class="mt-4 leading-7 text-slate-500">
                        {{ __('GarmentHub connects supplier discovery and procurement with everyday business management.') }}
                    </p>

                </div>

                {{-- Workflow steps --}}
                <ol class="mt-16 grid gap-10 md:grid-cols-2 lg:grid-cols-4">

                    @foreach ($workflowSteps as $index => $step)
                        <li class="border-t border-violet-700 pt-6">

                            {{-- Step number --}}
                            <span class="text-sm tabular-nums text-violet-700">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            {{-- Step title --}}
                            <h3 class="mt-3 font-medium">
                                {{ $step['title'] }}
                            </h3>

                            {{-- Step description --}}
                            <p class="mt-2 text-sm leading-6 text-slate-500">
                                {{ $step['description'] }}
                            </p>

                        </li>
                    @endforeach

                </ol>

            </div>

        </section>

        {{-- ==========================================
            7. ABOUT SECTION
            Introduce the GarmentHub platform.
        ========================================== --}}

        <section id="about" class="scroll-mt-16 border-t border-violet-100 bg-white">

            <div class="mx-auto grid max-w-6xl items-center gap-16 px-6 py-24 lg:grid-cols-2">

                {{-- About image --}}
                <img src="https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1200&q=80"
                    alt="{{ __('Garment business operations') }}" loading="lazy"
                    class="aspect-[4/3] w-full rounded-md object-cover">

                {{-- About text --}}
                <div class="max-w-2xl">

                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-violet-700">
                        {{ __('About') }}
                    </p>

                    <h2 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">
                        {{ __('A more organized way to run a garment business.') }}
                    </h2>

                    <p class="mt-4 leading-7 text-slate-500">
                        {{ __('GarmentHub brings raw materials, finished goods, production, sales, expenses and wages together — alongside a marketplace for suppliers and materials.') }}
                    </p>

                </div>

            </div>

        </section>

        {{-- ==========================================
            8. CONTACT SECTION
            Provide registration and login links.
        ========================================== --}}

        <section id="contact" class="scroll-mt-16 bg-violet-900 text-white">

            <div
                class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-8 px-6 py-20 md:flex-row md:items-end">

                {{-- Contact heading --}}
                <div>

                    <h2 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                        {{ __('Have questions about GarmentHub?') }}
                    </h2>

                    <p class="mt-4 max-w-lg opacity-70">
                        {{ __('Create an account to access business management and procurement tools.') }}
                    </p>

                </div>

                {{-- Registration and login buttons --}}
                <div class="flex gap-3">

                    <a href="{{ route('register') }}"
                        class="rounded-md bg-white px-6 py-3 text-sm font-medium text-violet-900 hover:opacity-90">
                        {{ __('Register') }}
                    </a>

                    <a href="{{ route('login') }}"
                        class="rounded-md border border-white/30 px-6 py-3 text-sm font-medium hover:bg-white/10">
                        {{ __('Log in') }}
                    </a>

                </div>

            </div>

        </section>

    </div>

@endsection
