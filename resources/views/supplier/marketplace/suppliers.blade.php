@extends('layouts.public')

@section('title', __('Supplier Profiles | GarmentHub'))

@section('content')
    <main class="min-h-[calc(100vh-5.75rem)] bg-[#f5f5f4] py-8" style="padding-left: calc(clamp(18px, 3.5vw, 64px) + 20px); padding-right: calc(clamp(18px, 3.5vw, 64px) + 20px)">
        <div class="mx-auto max-w-[1440px]">
            <header class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">{{ __('Supplier marketplace') }}</p>
                    <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">{{ __('Find garment suppliers.') }}</h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">{{ __('Explore supplier profiles and connect with partners for your garment business.') }}</p>
                </div>
                <form action="{{ route('supplier.marketplace.public') }}" method="GET" class="flex w-full max-w-md gap-2 rounded-xl border border-slate-200 bg-white p-2 shadow-sm sm:w-auto">
                    <label for="supplier-search" class="sr-only">{{ __('Search supplier profiles') }}</label>
                    <input id="supplier-search" name="q" type="search" value="{{ request('q') }}" placeholder="{{ __('Search suppliers') }}" class="min-w-0 flex-1 rounded-lg border-0 px-3 py-2 text-sm text-slate-800 outline-none ring-0 placeholder:text-slate-400 focus:ring-2 focus:ring-blue-100">
                    <button type="submit" class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-800">{{ __('Search') }}</button>
                </form>
            </header>

            <section class="mt-7 grid items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-4" aria-label="{{ __('Supplier profiles') }}">
                @forelse ($suppliers as $supplier)
                    @include('supplier.marketplace.partials.profile-card', ['supplier' => $supplier])
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                        <h2 class="text-lg font-bold text-slate-900">{{ __('No supplier profiles found') }}</h2>
                        <p class="mt-2 text-sm text-slate-500">{{ __('Supplier profiles will appear here when suppliers join GarmentHub.') }}</p>
                    </div>
                @endforelse
            </section>

            <div class="mt-8">{{ $suppliers->links() }}</div>
        </div>
    </main>
@endsection
