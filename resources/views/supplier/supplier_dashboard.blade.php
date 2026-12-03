@php
    $firstName = explode(' ', auth()->user()->name)[0];
@endphp

<div class="space-y-6">
    <section class="relative isolate overflow-hidden rounded-2xl bg-[#24143f] px-6 py-8 text-white sm:px-8">
        <div class="absolute -right-16 -top-16 -z-10 h-64 w-64 rounded-full bg-violet-600/40 blur-3xl"></div>
        <div class="absolute -bottom-20 left-1/3 -z-10 h-56 w-56 rounded-full bg-fuchsia-500/20 blur-3xl"></div>
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-violet-300">{{ now()->format('l, F j, Y') }}</p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">{{ __('Welcome back') }}, {{ $firstName }}</h1>
        <p class="mt-2 max-w-xl text-sm text-violet-100/70">{{ __('Your workspace is ready. Use the menu to open the modules available to your role.') }}</p>
    </section>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @can('view supplier marketplace')
            <article class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Supplier Marketplace') }}</p>
                <p class="mt-3 text-sm text-slate-500">{{ __('Browse and manage material listings.') }}</p>
            </article>
        @endcan
        @can('view rfqs')
            <article class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Open RFQs') }}</p>
                <p class="mt-3 text-sm text-slate-500">{{ __('Review incoming buyer requests.') }}</p>
            </article>
        @endcan
        @can('view quotations')
            <article class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Quotations') }}</p>
                <p class="mt-3 text-sm text-slate-500">{{ __('Track submitted quotations.') }}</p>
            </article>
        @endcan
        @can('view purchase orders')
            <article class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Purchase Orders') }}</p>
                <p class="mt-3 text-sm text-slate-500">{{ __('Follow orders and delivery status.') }}</p>
            </article>
        @endcan
    </div>
</div>
