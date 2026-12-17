@extends('layouts.public')

@section('title', __('Material Listings | GarmentHub'))

@section('content')
    <main class="min-h-[70vh] bg-slate-50 px-4 py-12 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ __('Materials') }}</h1>
                <form action="{{ route('materials.public') }}" method="GET" class="flex w-full max-w-md gap-2 rounded-xl border border-slate-200 bg-white p-2 shadow-sm sm:w-auto">
                    <label for="material-search" class="sr-only">{{ __('Search material listings') }}</label>
                    <input id="material-search" name="q" type="search" value="{{ request('q') }}" placeholder="{{ __('Search materials or suppliers') }}" class="min-w-0 flex-1 rounded-lg border-0 px-3 py-2 text-sm text-slate-800 outline-none ring-0 placeholder:text-slate-400 focus:ring-2 focus:ring-violet-100">
                    <button type="submit" class="rounded-lg bg-violet-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-violet-800">{{ __('Search') }}</button>
                </form>
            </header>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm text-slate-500">{{ trans_choice(':count supplier material post|:count supplier material posts', $listings->total(), ['count' => $listings->total()]) }}</p>
            </div>

            <section class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3" aria-label="{{ __('Supplier material listings') }}">
                @forelse ($listings as $listing)
                    @php
                        $materialImage = $listing->media->first()?->url;
                        $materialImage = $materialImage
                            ? (str_starts_with($materialImage, 'http') ? $materialImage : \Illuminate\Support\Facades\Storage::disk('public')->url($materialImage))
                            : null;
                    @endphp
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-violet-200 hover:shadow-lg">
                        <div class="flex h-48 items-center justify-center overflow-hidden bg-violet-50">
                            @if ($materialImage)
                                <img src="{{ $materialImage }}" alt="{{ $listing->material?->material_name }}" class="h-full w-full object-cover" loading="lazy">
                            @else
                                <span class="text-5xl text-violet-300" aria-hidden="true">&#10022;</span>
                            @endif
                        </div>
                        <div class="p-5">
                            <p class="text-xs font-semibold uppercase tracking-wide text-violet-700">{{ $listing->material?->category?->category_name ?? __('Material') }}</p>
                            <h2 class="mt-1 text-lg font-bold text-slate-900">{{ $listing->material?->material_name ?? __('Material listing') }}</h2>
                            <p class="mt-1 text-sm text-slate-500">{{ __('Supplier') }}: {{ $listing->supplierProfile?->supplier_name ?? '—' }}</p>
                            @if ($listing->description)
                                <p class="mt-3 line-clamp-2 text-sm leading-5 text-slate-600">{{ $listing->description }}</p>
                            @endif
                            <div class="mt-5 flex items-end justify-between gap-3 border-t border-slate-100 pt-4">
                                <div>
                                    <p class="text-xs text-slate-400">{{ __('Unit price') }}</p>
                                    <p class="mt-1 font-bold text-slate-900">{{ $listing->unit_price !== null ? 'MMK ' . number_format((float) $listing->unit_price, 2) : __('Contact supplier') }}@if ($listing->unit_price !== null)<span class="font-normal text-slate-500"> / {{ $listing->material?->measurementUnit?->unit_name ?? __('unit') }}</span>@endif</p>
                                </div>
                                @if ($listing->minimum_order_quantity)
                                    <p class="text-right text-xs text-slate-500">{{ __('Minimum order') }}<br><span class="font-semibold text-slate-700">{{ rtrim(rtrim(number_format((float) $listing->minimum_order_quantity, 3), '0'), '.') }} {{ $listing->material?->measurementUnit?->unit_name ?? __('unit') }}</span></p>
                                @endif
                            </div>
                            @if ($listing->colors->isNotEmpty())
                                <div class="mt-4 flex flex-wrap gap-1.5" aria-label="{{ __('Available colors') }}">
                                    @foreach ($listing->colors as $color)
                                        <span class="rounded-full border border-slate-200 px-2.5 py-1 text-xs text-slate-600">{{ $color->color_name }}</span>
                                    @endforeach
                                </div>
                            @endif
                            @if ($marketplaceRoleSlug)
                                <a href="{{ route('supplier.marketplace.index', ['roleSlug' => $marketplaceRoleSlug, 'add_material' => $listing->id]) }}" class="mt-5 flex w-full items-center justify-center rounded-xl bg-[#51000E] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#6b0012] focus:outline-none focus:ring-2 focus:ring-[#51000E] focus:ring-offset-2">
                                    {{ __('Add to RFQ Cart') }}
                                </a>
                            @elseif (!auth()->check())
                                <a href="{{ route('login') }}" class="mt-5 flex w-full items-center justify-center rounded-xl border border-[#51000E] px-4 py-3 text-sm font-semibold text-[#51000E] transition hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-[#51000E] focus:ring-offset-2">
                                    {{ __('Sign in to request a quote') }}
                                </a>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                        <h2 class="text-lg font-bold text-slate-900">{{ __('No material listings found') }}</h2>
                        <p class="mt-2 text-sm text-slate-500">{{ __('Try a different search or category, or check back later.') }}</p>
                    </div>
                @endforelse
            </section>

            <div class="mt-8">{{ $listings->links() }}</div>
        </div>
    </main>
@endsection
