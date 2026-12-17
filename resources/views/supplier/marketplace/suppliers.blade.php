@extends('layouts.public')

@section('title', __('Supplier Profiles | GarmentHub'))

@section('content')
    <main class="min-h-[calc(100vh-5.75rem)] bg-slate-50 px-4 py-7 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">
            <section class="grid items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3" aria-label="{{ __('Supplier profiles') }}">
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
