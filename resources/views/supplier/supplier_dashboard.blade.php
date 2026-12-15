@php
    $firstName = auth()->user()
        ? \Illuminate\Support\Str::of(auth()->user()->name)
            ->explode(' ')
            ->first()
        : __('Supplier');

    // Build links to supplier modules using the current role slug.
    $moduleLink = fn(string $module) => route('role.module', [
        'roleSlug' => request()->route('roleSlug', 'supplier'),
        'module' => $module,
    ]);
@endphp

<div class="space-y-6">
    {{-- Welcome header --}}
    <section class="relative isolate overflow-hidden rounded-2xl bg-[#24143f] px-6 py-7 text-white sm:px-8">
        <div class="absolute -right-16 -top-16 -z-10 h-64 w-64 rounded-full bg-violet-600/30 blur-3xl"></div>
        <div class="absolute -bottom-20 left-1/3 -z-10 h-56 w-56 rounded-full bg-fuchsia-500/20 blur-3xl"></div>

        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-violet-300">
                    {{ now()->format('l, F j, Y') }}
                </p>

                <h1 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">
                    {{ __('Welcome back') }}, {{ $firstName }}
                </h1>

                <p class="mt-2 max-w-2xl text-sm leading-6 text-violet-100/75">
                    {{ __('Manage your material listings, respond to buyer requests, and keep orders moving through delivery.') }}
                </p>
            </div>

            @can('manage material listings')
                <a href="{{ $moduleLink('supplier-material-listings') }}"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-[#24143f] shadow-sm transition hover:bg-violet-50">
                    <x-icon name="plus" class="h-4 w-4" />
                    {{ __('Manage Listings') }}
                </a>
            @endcan
        </div>
    </section>

    {{-- Supplier workflow --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-slate-900">
                {{ __('Supplier Operations') }}
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                {{ __('Access the key stages of your supplier workflow.') }}
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @can('manage material listings')
                <a href="{{ $moduleLink('supplier-material-listings') }}"
                    class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-violet-200 hover:shadow-md">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                        <x-icon name="layers" class="h-5 w-5" />
                    </div>

                    <h3 class="mt-4 font-semibold text-slate-900">
                        {{ __('Material Listings') }}
                    </h3>

                    <p class="mt-1 text-sm leading-5 text-slate-500">
                        {{ __('Maintain your materials, descriptions, and listing details.') }}
                    </p>

                    <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-violet-700">
                        {{ __('Open listings') }}
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </span>
                </a>
            @endcan

            @can('view material requests')
                <a href="{{ $moduleLink('supplier-material-requests') }}"
                    class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-violet-200 hover:shadow-md">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                        <x-icon name="mail" class="h-5 w-5" />
                    </div>

                    <h3 class="mt-4 font-semibold text-slate-900">
                        {{ __('Material Requests') }}
                    </h3>

                    <p class="mt-1 text-sm leading-5 text-slate-500">
                        {{ __('Review buyer requests and prepare your responses or quotations.') }}
                    </p>

                    <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-violet-700">
                        {{ __('Review requests') }}
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </span>
                </a>
            @endcan

            @can('view purchase orders')
                <a href="{{ $moduleLink('purchase-orders') }}"
                    class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-violet-200 hover:shadow-md">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                        <x-icon name="clipboard-list" class="h-5 w-5" />
                    </div>

                    <h3 class="mt-4 font-semibold text-slate-900">
                        {{ __('Purchase Orders') }}
                    </h3>

                    <p class="mt-1 text-sm leading-5 text-slate-500">
                        {{ __('Review buyer orders and manage order confirmation and fulfilment.') }}
                    </p>

                    <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-violet-700">
                        {{ __('View orders') }}
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </span>
                </a>
            @endcan

            @can('view shipments and delivery')
                <a href="{{ route('role.shipments-delivery.index', ['roleSlug' => request()->route('roleSlug')]) }}"
                    class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-violet-200 hover:shadow-md">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <x-icon name="truck" class="h-5 w-5" />
                    </div>

                    <h3 class="mt-4 font-semibold text-slate-900">
                        {{ __('Shipments & Delivery') }}
                    </h3>

                    <p class="mt-1 text-sm leading-5 text-slate-500">
                        {{ __('Update shipment details and keep buyers informed about delivery.') }}
                    </p>

                    <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-violet-700">
                        {{ __('Track shipments') }}
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </span>
                </a>
            @endcan
        </div>
    </section>

    {{-- Workflow guidance --}}
    <section class="rounded-2xl border border-violet-100 bg-violet-50/60 p-5 sm:p-6">
        <div class="flex items-start gap-3">
            <div
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-violet-700 shadow-sm">
                <x-icon name="info" class="h-5 w-5" />
            </div>

            <div>
                <h2 class="font-semibold text-slate-900">
                    {{ __('Supplier workflow') }}
                </h2>

                <p class="mt-1 text-sm leading-6 text-slate-600">
                    {{ __('Keep your listings up to date, respond to buyer material requests, confirm purchase orders, and update shipment information as orders are fulfilled.') }}
                </p>
            </div>
        </div>
    </section>
</div>
