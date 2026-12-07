@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-slate-50/80 px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

            {{-- Header --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-violet-50 px-3 py-1 text-xs font-semibold text-violet-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-violet-600"></span>
                        Supplier workspace
                    </span>
                    <h1 class="mt-2 text-2xl font-bold text-slate-900 sm:text-3xl">
                        Material listings
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Manage the materials you offer to business buyers.
                    </p>
                </div>

                <button type="button" onclick="document.getElementById('addMaterialModal').classList.remove('hidden')"
                    class="rounded-xl bg-violet-700 px-5 py-3 text-sm font-semibold text-white hover:bg-violet-800">
                    + Add material
                </button>
            </div>

            {{-- Summary --}}
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Total listings</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">
                        {{ $listings->total() }}
                    </p>
                </div>

                <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Current page</p>
                    <p class="mt-2 text-3xl font-bold text-emerald-700">
                        {{ $listings->count() }}
                    </p>
                </div>

                <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Pending review</p>
                    <p class="mt-2 text-3xl font-bold text-amber-700">
                        {{ $listings->where('reviewed_at', null)->count() }}
                    </p>
                </div>
            </div>

            {{-- Search --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <form method="GET" action="{{ request()->url() }}" class="flex flex-col gap-3 sm:flex-row">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search material name or code..."
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-400 focus:outline-none focus:ring-4 focus:ring-violet-50">

                    <button type="submit"
                        class="rounded-xl bg-violet-700 px-6 py-3 text-sm font-semibold text-white hover:bg-violet-800">
                        Search
                    </button>

                    <a href="{{ request()->url() }}"
                        class="rounded-xl border border-slate-200 px-6 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Clear
                    </a>
                </form>
            </div>

            {{-- Listings --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="font-semibold text-slate-900">My materials</h2>
                    <p class="mt-1 text-xs text-slate-500">Materials saved in your supplier account.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-4">Material</th>
                                <th class="px-4 py-4">Category</th>
                                <th class="px-4 py-4">Unit</th>
                                <th class="px-4 py-4">Price</th>
                                <th class="px-4 py-4">Minimum order</th>
                                <th class="px-4 py-4">Availability</th>
                                <th class="px-5 py-4">Review</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($listings as $listing)
                                <tr class="hover:bg-violet-50/30">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-900">
                                            {{ $listing->material?->material_name ?? 'Unknown material' }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $listing->material?->material_code ?? 'No code' }}
                                        </p>
                                    </td>

                                    <td class="px-4 py-4 text-slate-600">
                                        {{ $listing->material?->category?->category_name ?? '—' }}
                                    </td>

                                    <td class="px-4 py-4 text-slate-600">
                                        {{ $listing->material?->measurementUnit?->unit_symbol ?? '—' }}
                                    </td>

                                    <td class="px-4 py-4 font-semibold text-slate-800">
                                        @if ($listing->unit_price !== null)
                                            MMK {{ number_format((float) $listing->unit_price, 2) }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td class="px-4 py-4 text-slate-600">
                                        {{ $listing->minimum_order_quantity !== null ? number_format((float) $listing->minimum_order_quantity, 3) : '—' }}
                                    </td>

                                    <td class="px-4 py-4">
                                        @php
                                            $availability = $availabilityStatuses->firstWhere(
                                                'id',
                                                $listing->availability_status_id,
                                            );
                                        @endphp

                                        <span
                                            class="rounded-full px-3 py-1 text-xs font-semibold
                                        {{ $availability?->key === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $availability?->label ?? ($availability?->value ?? 'Not set') }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($listing->reviewed_at === null)
                                            <span
                                                class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                                Pending review
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-500">
                                                Reviewed
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-16 text-center">
                                        <div class="text-base font-semibold text-slate-800">
                                            No materials listed yet
                                        </div>
                                        <p class="mt-2 text-sm text-slate-500">
                                            Click “Add material” to post your first material.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $listings->links() }}
                </div>
            </section>
        </div>
    </div>

    {{-- Add material modal --}}
    <div id="addMaterialModal"
        class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-slate-950/50 p-4">
        <div class="my-8 w-full max-w-2xl rounded-2xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Add material</h2>
                    <p class="mt-1 text-xs text-slate-500">Enter your material and listing information.</p>
                </div>

                <button type="button" onclick="document.getElementById('addMaterialModal').classList.add('hidden')"
                    class="rounded-lg px-3 py-2 text-slate-400 hover:bg-slate-100">
                    ✕
                </button>
            </div>

            {{-- POST endpoint will be connected in the next step --}}
            <form method="POST" action="{{ route('role.supplier.material-listings.store', ['roleSlug' => 'supplier']) }}"
                class="space-y-5 p-6"> @csrf

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Material name <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="material_name" maxlength="180" required value="{{ old('material_name') }}"
                        placeholder="e.g. Cotton Single Jersey"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-400 focus:outline-none focus:ring-4 focus:ring-violet-50">
                    @error('material_name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Material code <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="material_code" maxlength="50" required value="{{ old('material_code') }}"
                        placeholder="e.g. FAB-COT-001"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-400 focus:outline-none focus:ring-4 focus:ring-violet-50">
                    @error('material_code')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Category <span class="text-rose-500">*</span>
                        </label>
                        <select name="material_category_id" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm focus:border-violet-400 focus:outline-none focus:ring-4 focus:ring-violet-50">
                            <option value="">Select category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('material_category_id') == $category->id)>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('material_category_id')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Measurement unit <span class="text-rose-500">*</span>
                        </label>
                        <select name="measurement_unit_id" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm focus:border-violet-400 focus:outline-none focus:ring-4 focus:ring-violet-50">
                            <option value="">Select unit</option>
                            @foreach ($measurementUnits as $unit)
                                <option value="{{ $unit->id }}" @selected(old('measurement_unit_id') == $unit->id)>
                                    {{ $unit->unit_name }} ({{ $unit->unit_symbol }})
                                </option>
                            @endforeach
                        </select>
                        @error('measurement_unit_id')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Material description
                    </label>
                    <textarea name="material_description" rows="3" placeholder="Describe the material..."
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-400 focus:outline-none focus:ring-4 focus:ring-violet-50">{{ old('material_description') }}</textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Unit price (MMK)
                        </label>
                        <input type="number" name="unit_price" min="0" step="0.01"
                            value="{{ old('unit_price') }}" placeholder="8500"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-400 focus:outline-none focus:ring-4 focus:ring-violet-50">
                        @error('unit_price')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Minimum order quantity
                        </label>
                        <input type="number" name="minimum_order_quantity" min="0" step="0.001"
                            value="{{ old('minimum_order_quantity') }}" placeholder="100"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-400 focus:outline-none focus:ring-4 focus:ring-violet-50">
                        @error('minimum_order_quantity')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Availability <span class="text-rose-500">*</span>
                    </label>
                    <select name="availability_status_id" required
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm focus:border-violet-400 focus:outline-none focus:ring-4 focus:ring-violet-50">
                        <option value="">Select availability</option>
                        @foreach ($availabilityStatuses as $status)
                            <option value="{{ $status->id }}" @selected(old('availability_status_id') == $status->id)>
                                {{ $status->label ?? $status->value }}
                            </option>
                        @endforeach
                    </select>
                    @error('availability_status_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Listing description
                    </label>
                    <textarea name="listing_description" rows="3" placeholder="Add any additional information for buyers..."
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-400 focus:outline-none focus:ring-4 focus:ring-violet-50">{{ old('listing_description') }}</textarea>
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                    <button type="button" onclick="document.getElementById('addMaterialModal').classList.add('hidden')"
                        class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Cancel
                    </button>

                    <button type="submit"
                        class="rounded-xl bg-violet-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-800">
                        Save material
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
