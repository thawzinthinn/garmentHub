@extends('layouts.public')

@section('title', __('Supplier Profiles | GarmentHub'))

@section('content')
    <main class="min-h-[calc(100vh-5.75rem)] bg-slate-50 px-4 py-7 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">
            <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ __('Supplier profiles') }}</h1>
                <form action="{{ route('supplier.marketplace.public') }}" method="GET" class="flex w-full max-w-md gap-2 rounded-xl border border-slate-200 bg-white p-2 shadow-sm sm:w-auto">
                    <label for="supplier-search" class="sr-only">{{ __('Search supplier profiles') }}</label>
                    <input id="supplier-search" name="q" type="search" value="{{ request('q') }}" placeholder="{{ __('Search suppliers') }}" class="min-w-0 flex-1 rounded-lg border-0 px-3 py-2 text-sm text-slate-800 outline-none ring-0 placeholder:text-slate-400 focus:ring-2 focus:ring-violet-100">
                    <button type="submit" class="rounded-lg bg-violet-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-violet-800">{{ __('Search') }}</button>
                </form>
            </header>

            <section class="mt-5 grid gap-4 sm:grid-cols-2" aria-label="{{ __('Supplier profiles') }}">
                @forelse ($suppliers as $supplier)
                    @include('supplier.marketplace.partials.profile-card', ['supplier' => $supplier])
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                        <h2 class="text-lg font-bold text-slate-900">{{ __('No supplier profiles found') }}</h2>
                        <p class="mt-2 text-sm text-slate-500">{{ __('Supplier profiles will appear here when suppliers join GarmentHub.') }}</p>
                    </div>
                @endforelse
            </section>

            <div class="mt-6">{{ $suppliers->links() }}</div>
        </div>
    </main>
@endsection
