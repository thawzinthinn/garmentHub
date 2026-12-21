@extends('layouts.app')

@section('title', 'Material Listings')
@section('hidePageHeading', 'true')

@section('content')
    <div class="min-h-[calc(100vh-4.5rem)] bg-[#f1f2f4] p-4 sm:p-6 lg:p-8">
        <div class="space-y-6">

            {{-- Header --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Material listings
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Manage the materials you offer to business buyers.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button type="button" onclick="openAddModal()"
                        style="background-color: #005BFF; color: #ffffff;"
                        class="rounded-xl px-5 py-3 text-sm font-semibold text-white shadow-[inset_0_1px_1px_rgba(255,255,255,0.12),0_3px_7px_rgba(0,0,0,0.08)] transition hover:bg-[#004FE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#005BFF] focus-visible:ring-offset-2">
                        <span aria-hidden="true" class="mr-1 text-base">+</span>Add material
                    </button>
                </div>
            </div>

            @if (session('success'))
                <div role="status" class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0" />
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            {{-- Listing decision notifications --}}
            <div id="supplier-notification-overlay" class="fixed inset-0 z-[70] hidden bg-slate-950/50 backdrop-blur-[2px]" onclick="closeSupplierNotifications()"></div>
            <aside id="supplier-notification-sidebar" role="dialog" aria-modal="true" aria-labelledby="supplier-notification-title"
                class="fixed inset-y-0 right-0 z-[80] flex w-full max-w-md translate-x-full flex-col bg-white shadow-2xl transition-transform duration-300">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5">
                    <div>
                        <h2 id="supplier-notification-title" class="text-lg font-bold text-slate-900">Notifications</h2>
                        <p class="mt-1 text-xs text-slate-500">Updates about your material listings.</p>
                    </div>
                    <button type="button" onclick="closeSupplierNotifications()" aria-label="Close notifications"
                        class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-width="1.8" d="m18 6-12 12M6 6l12 12" /></svg>
                    </button>
                </div>
                <div class="flex-1 space-y-3 overflow-y-auto p-5">
                    @forelse ($listingNotifications ?? collect() as $notification)
                        @php
                            $wasRejected = str_contains(strtolower($notification->title), 'rejected');
                        @endphp
                        <article class="rounded-xl border p-4 {{ $wasRejected ? 'border-rose-200 bg-rose-50/70' : 'border-emerald-200 bg-emerald-50/70' }} {{ $notification->read_at ? 'opacity-80' : '' }}">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="text-sm font-semibold {{ $wasRejected ? 'text-rose-900' : 'text-emerald-900' }}">{{ $notification->title }}</h3>
                                @if (!$notification->read_at)
                                    <span class="shrink-0 rounded-full bg-white px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-blue-700">New</span>
                                @endif
                            </div>
                            <p class="mt-2 whitespace-pre-line text-sm leading-6 {{ $wasRejected ? 'text-rose-800' : 'text-emerald-800' }}">{{ $notification->message }}</p>
                            <time class="mt-3 block text-xs text-slate-500" datetime="{{ \Illuminate\Support\Carbon::parse($notification->created_at)->toIso8601String() }}">{{ \Illuminate\Support\Carbon::parse($notification->created_at)->diffForHumans() }}</time>
                        </article>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-300 px-5 py-10 text-center">
                            <p class="text-sm font-semibold text-slate-800">No listing notifications yet</p>
                            <p class="mt-1 text-xs leading-5 text-slate-500">Approval and rejection updates will appear here.</p>
                        </div>
                    @endforelse
                </div>
                @if (($unreadListingNotificationCount ?? 0) > 0)
                    <div class="border-t border-slate-100 p-5">
                        <form method="POST" action="{{ route('role.supplier.material-listings.notifications.read', ['roleSlug' => request()->route('roleSlug', 'supplier')]) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800">Mark all as read</button>
                        </form>
                    </div>
                @endif
            </aside>

            @if ($errors->any())
                <div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-700">
                    <p class="font-semibold">Please check the following errors:</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Listings table --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-4 lg:flex-row lg:items-end lg:justify-between">
                    <div class="shrink-0">
                        <h2 class="font-semibold text-slate-900">My materials</h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Materials saved in your supplier account.
                        </p>
                    </div>
                    <div class="w-full lg:max-w-2xl">
                        <input id="material-listing-search" type="search" name="search" value="{{ request('search') }}"
                            placeholder="Search material name or code..."
                            aria-label="Search material name or code"
                            class="w-full min-w-0 rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm">
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1000px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-4">Material</th>
                                <th class="px-4 py-4">Category</th>
                                <th class="px-4 py-4">Unit</th>
                                <th class="px-4 py-4">Price</th>
                                <th class="px-4 py-4">Minimum order</th>
                                <th class="px-4 py-4">Availability</th>
                                <th class="px-5 py-4">Review</th>
                                <th class="px-5 py-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody id="supplier-material-listings-body" class="divide-y divide-slate-100">
                            @forelse ($listings as $listing)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-900">
                                            {{ $listing->material?->material_name ?? 'Unknown material' }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $listing->material?->material_code ?? 'No code' }}
                                        </p>

                                        <div class="mt-2 flex flex-wrap gap-1.5">
                                            @forelse ($listing->colors as $color)
                                                <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-2 py-1 text-[11px] text-slate-600">
                                                    <span class="h-3 w-3 rounded-full border border-slate-300"
                                                        style="background-color: {{ $color->color_code }}"></span>
                                                    {{ $color->color_name }}
                                                </span>
                                            @empty
                                                <span class="text-xs text-slate-400">No colors selected</span>
                                            @endforelse
                                        </div>

                                    </td>

                                    <td class="px-4 py-4 text-slate-600">
                                        {{ $listing->material?->category?->category_name ?? '—' }}
                                    </td>

                                    <td class="px-4 py-4 text-slate-600">
                                        {{ $listing->material?->measurementUnit?->unit_symbol ?? '—' }}
                                    </td>

                                    <td class="px-4 py-4 font-semibold text-slate-800">
                                        {{ $listing->unit_price !== null ? 'MMK ' . number_format((float) $listing->unit_price, 2) : '—' }}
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
                                        @if ($listing->reviewStatus?->key === 'rejected')
                                            <div class="space-y-2">
                                                <span
                                                    class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                                    Rejected
                                                </span>
                                            </div>
                                        @elseif ($listing->reviewStatus?->key === 'approved')
                                            <span
                                                class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                                Accepted
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                                Posted
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <button type="button" onclick="openEditModal(@js([
    'id' => $listing->id,
    'materialName' => $listing->material?->material_name,
    'materialCode' => $listing->material?->material_code,
    'categoryId' => $listing->material?->material_category_id,
    'unitId' => $listing->material?->measurement_unit_id,
    'materialDescription' => $listing->material?->description,
    'unitPrice' => $listing->unit_price,
    'minimumOrder' => $listing->minimum_order_quantity,
    'availabilityStatusId' => $listing->availability_status_id,
    'colors' => $listing->colors->pluck('id')->values(),
    'photos' => $listing->media
        ->map(
            fn($photo) => [
                'id' => $photo->id,
                'url' => asset('storage/' . $photo->url),
                'name' => $photo->original_filename,
            ],
        )
        ->values(),
]))"
                                                class="neutral-action rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-blue-700 transition hover:border-blue-300 hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                                                Edit
                                            </button>

                                            <button type="button"
                                                onclick="openDeleteModal(
                                                    @js(
    route('role.supplier.material-listings.destroy', [
        'roleSlug' => 'supplier',
        'listing' => $listing->id,
    ]),
),
                                                    @js($listing->material?->material_name)
                                                )"
                                                class="neutral-action rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-16 text-center">
                                        <p class="font-semibold text-slate-800">
                                            {{ request('search') ? 'No matching materials found' : 'No materials listed yet' }}
                                        </p>
                                        <p class="mt-2 text-sm text-slate-500">
                                            Click “Add material” to post your first material.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div id="supplier-material-listings-pagination" class="border-t border-slate-100 px-5 py-4">
                    {{ $listings->links() }}
                </div>
            </section>
        </div>
    </div>

    {{-- Add / Edit modal --}}
    <div id="materialModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">

        <div
            class="relative my-auto flex max-h-[90vh] w-full max-w-3xl flex-col overflow-hidden rounded-2xl border border-blue-200 bg-white shadow-2xl">

            <div class="flex shrink-0 items-center justify-between border-b border-blue-100 bg-blue-50/70 px-6 py-5">
                <div>
                    <h2 id="materialModalTitle" class="text-xl font-bold text-slate-900">
                        Add material
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Enter your material and listing information.
                    </p>
                </div>

                <button type="button" onclick="closeMaterialModal()"
                    class="neutral-action rounded-lg px-3 py-2 text-slate-400 hover:bg-slate-100">
                    ✕
                </button>
            </div>

            <form id="materialForm" method="POST"
                action="{{ route('role.supplier.material-listings.store', ['roleSlug' => 'supplier']) }}"
                enctype="multipart/form-data" class="overflow-y-auto">

                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">

                <div class="space-y-6 p-6">

                    {{-- Material information --}}
                    <div id="materialInformation" class="space-y-4">
                        <h3 class="font-semibold text-blue-800">Material information</h3>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">
                                    Material name *
                                </label>
                                <input type="text" name="material_name" required
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                            </div>

                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">
                                    Material code *
                                </label>
                                <input type="text" name="material_code" required
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                            </div>

                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">
                                    Material category *
                                </label>
                                <select name="material_category_id" required
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                                    <option value="">Select category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">
                                            {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">
                                    Measurement unit *
                                </label>
                                <select name="measurement_unit_id" required
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                                    <option value="">Select unit</option>
                                    @foreach ($measurementUnits as $unit)
                                        <option value="{{ $unit->id }}">
                                            {{ $unit->unit_name }} ({{ $unit->unit_symbol }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">
                                Material description
                            </label>
                            <textarea name="material_description" rows="3"
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm"></textarea>
                        </div>
                    </div>

                    {{-- Listing information --}}
                    <div class="space-y-4">
                        <h3 class="font-semibold text-blue-800">Listing information</h3>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">
                                    Unit price (MMK)
                                </label>
                                <input type="number" id="unitPrice" name="unit_price" min="0" step="0.01"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                            </div>

                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">
                                    Minimum order quantity
                                </label>
                                <input type="number" id="minimumOrder" name="minimum_order_quantity" min="0"
                                    step="0.001" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="mb-1 block text-sm font-medium text-slate-700">
                                    Availability status *
                                </label>
                                <select id="availabilityStatus" name="availability_status_id" required
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                                    <option value="">Select availability</option>
                                    @foreach ($availabilityStatuses as $status)
                                        <option value="{{ $status->id }}">
                                            {{ $status->label ?? $status->value }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Colors --}}
                    <div id="colorSection" class="space-y-4">
                        <h3 class="font-semibold text-blue-800">Available colors</h3>

                        <div id="colorOptions" class="flex flex-wrap gap-2">
                            @forelse ($colors as $color)
                                <div data-color-option
                                    class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white p-1.5 transition-colors hover:border-blue-300">
                                    <label
                                        class="flex cursor-pointer items-center gap-2 rounded-md px-1.5 py-1">
                                        <input type="checkbox" name="colors[]" value="{{ $color->id }}">
                                        <span class="h-5 w-5 rounded-full border border-slate-300"
                                            style="background-color: {{ $color->color_code }}"></span>
                                        <span class="text-sm text-slate-700">
                                            {{ $color->color_name }}
                                        </span>
                                    </label>
                                    <button type="button" data-remove-color
                                        class="neutral-action flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-lg leading-none text-slate-400 transition-colors hover:bg-rose-50 hover:text-rose-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-300"
                                        aria-label="Remove {{ $color->color_name }} from this form"
                                        title="Remove color from this form">&times;</button>
                                </div>
                            @empty
                                <p id="noColorsMessage" class="text-sm text-slate-500">
                                    No colors available.
                                </p>
                            @endforelse
                        </div>

                        <div class="rounded-xl border border-blue-100 bg-blue-50/60 p-4">
                            <p class="mb-3 text-sm font-semibold text-blue-800">
                                Add a new color
                            </p>

                            <div class="flex flex-col gap-3 sm:flex-row">
                                <input type="text" id="newColorName" placeholder="Color name"
                                    class="flex-1 rounded-lg border border-slate-200 px-3 py-2 text-sm">

                                <input type="color" id="newColorCode" value="#000000"
                                    class="h-10 w-full rounded-lg border border-slate-200 sm:w-16">

                                <button type="button" id="addColorButton"
                                    class="rounded-lg bg-gradient-to-b from-[#005BFF] to-[#004FE0] px-4 py-2 text-sm font-semibold text-white shadow-[inset_0_1px_1px_rgba(255,255,255,0.12),0_3px_7px_rgba(0,0,0,0.08)] transition hover:from-[#004FE0] hover:to-[#003FB8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#005BFF] focus-visible:ring-offset-2">
                                    + Add color
                                </button>
                            </div>

                            <p id="colorMessage" class="mt-2 text-xs"></p>
                        </div>
                    </div>

                    {{-- Photos --}}
                    <div class="space-y-3">
                        <h3 class="font-semibold text-blue-800">Material photos</h3>

                        <input type="file" id="materialPhotos" name="photos[]" multiple
                            accept="image/jpeg,image/png,image/webp"
                            class="w-full rounded-xl border border-slate-200 p-3 text-sm">

                        <p class="text-xs text-slate-500">
                            You can upload up to 5 photos. Maximum 5 MB per photo.
                        </p>

                        <div id="existingPhotoPreview" class="grid grid-cols-2 gap-3 sm:grid-cols-4"></div>
                        <div id="photoPreview" class="grid grid-cols-2 gap-3 sm:grid-cols-4"></div>
                    </div>
                </div>

                {{-- Modal footer --}}
                <div class="flex shrink-0 justify-end gap-3 border-t border-slate-100 bg-white px-6 py-4">
                    <button type="button" onclick="closeMaterialModal()"
                        class="cancel-button rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700">
                        Cancel
                    </button>

                    <button type="submit" id="materialSubmitButton"
                        style="background-color: #005BFF; color: #ffffff;"
                        class="rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#004FE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#005BFF] focus-visible:ring-offset-2">
                        Create material
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete confirmation modal --}}
    <div id="deleteMaterialModal"
        class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">

        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-slate-900">
                    Delete material listing
                </h2>

                <button type="button" onclick="closeDeleteModal()"
                    class="rounded-lg px-3 py-2 text-slate-400 hover:bg-slate-100">
                    ✕
                </button>
            </div>

            <p class="mt-4 text-sm text-slate-600">
                Are you sure you want to delete
                <strong id="deleteMaterialName"></strong>?
                This action cannot be undone.
            </p>

            <form id="deleteMaterialForm" method="POST" class="mt-6 flex justify-end gap-3">
                @csrf
                @method('DELETE')

                <button type="button" onclick="closeDeleteModal()"
                    class="cancel-button rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700">
                    Cancel
                </button>

                <button type="submit"
                    class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                    Confirm delete
                </button>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const searchInput = document.getElementById('material-listing-search');
            const resultsBody = document.getElementById('supplier-material-listings-body');
            const pagination = document.getElementById('supplier-material-listings-pagination');
            if (!searchInput || !resultsBody || !pagination) return;

            let debounceTimer;
            let activeRequest = null;

            const loadListings = async (url, updateAddress = true) => {
                activeRequest?.abort();
                activeRequest = new AbortController();
                try {
                    const response = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                        signal: activeRequest.signal,
                    });
                    if (!response.ok) throw new Error('Could not load listings.');

                    const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                    const nextBody = page.getElementById('supplier-material-listings-body');
                    const nextPagination = page.getElementById('supplier-material-listings-pagination');
                    if (!nextBody || !nextPagination) throw new Error('Listing results were unavailable.');

                    resultsBody.replaceChildren(...Array.from(nextBody.childNodes, node => document.importNode(node, true)));
                    pagination.replaceChildren(...Array.from(nextPagination.childNodes, node => document.importNode(node, true)));
                    if (updateAddress) history.replaceState({}, '', url);
                } catch (error) {
                    if (error.name !== 'AbortError') window.location.assign(url);
                }
            };

            searchInput.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    const url = new URL(window.location.href);
                    const query = searchInput.value.trim();
                    if (query) url.searchParams.set('search', query);
                    else url.searchParams.delete('search');
                    url.searchParams.delete('page');
                    loadListings(url.toString());
                }, 250);
            });

            pagination.addEventListener('click', event => {
                const link = event.target.closest('a[href]');
                if (!link) return;
                event.preventDefault();
                loadListings(link.href);
            });
        })();

        const materialModal = document.getElementById('materialModal');
        const deleteModal = document.getElementById('deleteMaterialModal');
        const materialForm = document.getElementById('materialForm');
        const colorOptions = document.getElementById('colorOptions');

        const storeUrl = @json(route('role.supplier.material-listings.store', [
                'roleSlug' => 'supplier',
            ]));

        const updateUrlTemplate = @json(url('/supplier/supplier-material-listings'));

        let selectedPhotos = [];

        // Enable or disable material information fields.
        function setMaterialFieldsEnabled(enabled) {
            const fields = [
                'material_name',
                'material_code',
                'material_category_id',
                'measurement_unit_id',
                'material_description'
            ];

            fields.forEach(name => {
                const field = materialForm.querySelector(`[name="${name}"]`);
                if (field) field.disabled = !enabled;
            });
        }

        // Reset color selections.
        function resetColorSelections() {
            colorOptions.querySelectorAll('[data-color-option]').forEach(option => {
                option.classList.remove('hidden');
                const checkbox = option.querySelector('input[name="colors[]"]');
                checkbox.disabled = false;
                checkbox.checked = false;
            });
        }

        colorOptions.addEventListener('click', event => {
            const removeButton = event.target.closest('[data-remove-color]');
            if (!removeButton) return;

            const colorOption = removeButton.closest('[data-color-option]');
            const checkbox = colorOption?.querySelector('input[name="colors[]"]');
            if (!colorOption || !checkbox) return;

            checkbox.checked = false;
            checkbox.disabled = true;
            colorOption.classList.add('hidden');
        });

        // Add modal.
        function openAddModal() {
            materialForm.reset();

            materialForm.action = storeUrl;
            document.getElementById('formMethod').value = 'POST';

            document.getElementById('materialModalTitle').textContent = 'Add material';
            document.getElementById('materialSubmitButton').textContent = 'Create material';

            document.getElementById('materialInformation').classList.remove('hidden');
            document.getElementById('colorSection').classList.remove('hidden');

            setMaterialFieldsEnabled(true);
            resetColorSelections();

            document.getElementById('existingPhotoPreview').innerHTML = '';
            document.getElementById('colorMessage').textContent = '';
            document.getElementById('newColorName').value = '';

            selectedPhotos = [];
            updatePhotoPreview();

            materialModal.classList.remove('hidden');
            materialModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        // Edit modal.
        function openEditModal(listing) {
            materialForm.reset();

            materialForm.action = `${updateUrlTemplate}/${listing.id}`;
            document.getElementById('formMethod').value = 'PUT';

            document.getElementById('materialModalTitle').textContent = 'Edit material listing';
            document.getElementById('materialSubmitButton').textContent = 'Update listing';

            document.getElementById('materialInformation').classList.remove('hidden');

            // Show colors in edit mode too.
            document.getElementById('colorSection').classList.remove('hidden');

            setMaterialFieldsEnabled(true);

            materialForm.querySelector('[name="material_name"]').value =
                listing.materialName ?? '';

            materialForm.querySelector('[name="material_code"]').value =
                listing.materialCode ?? '';

            materialForm.querySelector('[name="material_category_id"]').value =
                listing.categoryId ?? '';

            materialForm.querySelector('[name="measurement_unit_id"]').value =
                listing.unitId ?? '';

            materialForm.querySelector('[name="material_description"]').value =
                listing.materialDescription ?? '';

            // Listing information.
            document.getElementById('unitPrice').value = listing.unitPrice ?? '';
            document.getElementById('minimumOrder').value = listing.minimumOrder ?? '';
            document.getElementById('availabilityStatus').value =
                listing.availabilityStatusId ?? '';

            // Select the colors already assigned to this listing.
            resetColorSelections();

            const selectedColorIds = (listing.colors || []).map(id => String(id));

            document.querySelectorAll('#colorOptions input[name="colors[]"]').forEach(checkbox => {
                checkbox.checked = selectedColorIds.includes(String(checkbox.value));
            });

            document.getElementById('colorMessage').textContent = '';
            document.getElementById('newColorName').value = '';

            // Clear newly selected photos.
            selectedPhotos = [];
            updatePhotoPreview();

            // Display existing photos and removal checkboxes.
            const existingPreview = document.getElementById('existingPhotoPreview');
            existingPreview.innerHTML = '';

            (listing.photos || []).forEach(photo => {
                const container = document.createElement('div');
                container.className = 'relative';

                const image = document.createElement('img');
                image.src = photo.url;
                image.alt = photo.name || 'Existing material photo';
                image.className =
                    'h-32 w-full rounded-lg border border-slate-200 object-cover';

                const label = document.createElement('label');
                label.className =
                    'mt-2 flex items-center gap-2 text-xs text-slate-600';

                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.name = 'remove_photo_ids[]';
                checkbox.value = photo.id;

                const text = document.createElement('span');
                text.textContent = 'Remove photo';

                label.append(checkbox, text);
                container.append(image, label);
                existingPreview.appendChild(container);
            });

            materialModal.classList.remove('hidden');
            materialModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeMaterialModal() {
            materialModal.classList.add('hidden');
            materialModal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        // Delete modal.
        function openDeleteModal(url, materialName) {
            document.getElementById('deleteMaterialForm').action = url;

            document.getElementById('deleteMaterialName').textContent =
                materialName || 'this material';

            deleteModal.classList.remove('hidden');
            deleteModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeDeleteModal() {
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        // Close modals when clicking the background.
        materialModal.addEventListener('click', function(event) {
            if (event.target === materialModal) {
                closeMaterialModal();
            }
        });

        deleteModal.addEventListener('click', function(event) {
            if (event.target === deleteModal) {
                closeDeleteModal();
            }
        });

        // Close modals with Escape.
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeMaterialModal();
                closeDeleteModal();
            }
        });

        // Add color using AJAX.
        const colorNameInput = document.getElementById('newColorName');
        const colorCodeInput = document.getElementById('newColorCode');
        colorNameInput.addEventListener('input', function() {
            const candidate = this.value.trim().toLowerCase();
            const probe = document.createElement('span');
            probe.style.color = '';
            probe.style.color = candidate;
            if (!probe.style.color) return;

            document.body.appendChild(probe);
            const rgb = getComputedStyle(probe).color.match(/\d+/g);
            probe.remove();
            if (rgb?.length >= 3) {
                colorCodeInput.value = '#' + rgb.slice(0, 3)
                    .map(value => Number(value).toString(16).padStart(2, '0'))
                    .join('');
            }
        });

        document.getElementById('addColorButton').addEventListener('click', async function() {
            const nameInput = document.getElementById('newColorName');
            const codeInput = document.getElementById('newColorCode');
            const message = document.getElementById('colorMessage');
            const button = this;

            const colorName = nameInput.value.trim();
            const colorCode = codeInput.value;

            if (!colorName) {
                message.textContent = 'Please enter a color name.';
                message.className = 'mt-2 text-xs text-rose-600';
                return;
            }

            button.disabled = true;
            button.textContent = 'Adding...';

            try {
                const csrfToken =
                    document.querySelector('meta[name="csrf-token"]')?.content ||
                    document.querySelector('input[name="_token"]')?.value;

                const response = await fetch(
                    @json(route('role.colors.store', ['roleSlug' => 'supplier'])), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            color_name: colorName,
                            color_code: colorCode
                        })
                    }
                );

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Unable to add color.');
                }

                const color = result.color ?? result.data?.color ?? result.data?.data ?? result.data;

                if (!color?.id) {
                    throw new Error(result.message || 'The server did not return the saved color.');
                }

                const colorOption = document.createElement('div');
                colorOption.dataset.colorOption = '';
                colorOption.className =
                    'inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white p-1.5 transition-colors hover:border-blue-300';

                const label = document.createElement('label');
                label.className =
                    'flex cursor-pointer items-center gap-2 rounded-md px-1.5 py-1';

                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.name = 'colors[]';
                checkbox.value = color.id;

                // Automatically select the newly added color.
                checkbox.checked = true;

                const swatch = document.createElement('span');
                swatch.className = 'h-5 w-5 rounded-full border border-slate-300';
                swatch.style.backgroundColor = color.color_code;

                const text = document.createElement('span');
                text.className = 'text-sm text-slate-700';
                text.textContent = color.color_name;

                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.dataset.removeColor = '';
                removeButton.className =
                    'neutral-action flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-lg leading-none text-slate-400 transition-colors hover:bg-rose-50 hover:text-rose-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-300';
                removeButton.setAttribute('aria-label', `Remove ${color.color_name} from this form`);
                removeButton.title = 'Remove color from this form';
                removeButton.textContent = '×';

                label.append(checkbox, swatch, text);
                colorOption.append(label, removeButton);
                colorOptions.appendChild(colorOption);

                document.getElementById('noColorsMessage')?.remove();

                nameInput.value = '';
                message.textContent = 'Color added and selected.';
                message.className = 'mt-2 text-xs text-emerald-600';

            } catch (error) {
                message.textContent = error.message;
                message.className = 'mt-2 text-xs text-rose-600';
            } finally {
                button.disabled = false;
                button.textContent = '+ Add color';
            }
        });

        // Photo selection.
        document.getElementById('materialPhotos').addEventListener('change', function(event) {
            const newFiles = Array.from(event.target.files);

            newFiles.forEach(file => {
                if (!file.type.startsWith('image/')) return;

                const alreadyExists = selectedPhotos.some(photo =>
                    photo.name === file.name &&
                    photo.size === file.size &&
                    photo.lastModified === file.lastModified
                );

                if (!alreadyExists) {
                    selectedPhotos.push(file);
                }
            });

            updatePhotoPreview();
        });

        function updatePhotoPreview() {
            const preview = document.getElementById('photoPreview');
            const input = document.getElementById('materialPhotos');

            preview.innerHTML = '';

            selectedPhotos.forEach((file, index) => {
                const container = document.createElement('div');
                container.className = 'relative';

                const image = document.createElement('img');
                const objectUrl = URL.createObjectURL(file);

                image.src = objectUrl;
                image.className =
                    'h-32 w-full rounded-lg border border-slate-200 object-cover';

                image.onload = () => URL.revokeObjectURL(objectUrl);

                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.textContent = '✕';
                removeButton.className =
                    'absolute right-2 top-2 rounded-full bg-slate-900/80 px-2 py-1 text-xs text-white hover:bg-rose-600';

                removeButton.addEventListener('click', function() {
                    selectedPhotos.splice(index, 1);
                    updatePhotoPreview();
                });

                const fileName = document.createElement('p');
                fileName.className = 'mt-1 truncate text-xs text-slate-500';
                fileName.textContent = file.name;

                container.append(image, removeButton, fileName);
                preview.appendChild(container);
            });

            const dataTransfer = new DataTransfer();

            selectedPhotos.forEach(file => {
                dataTransfer.items.add(file);
            });

            input.files = dataTransfer.files;
        }

        function openSupplierNotifications() {
            const sidebar = document.getElementById('supplier-notification-sidebar');
            const overlay = document.getElementById('supplier-notification-overlay');
            overlay.classList.remove('hidden');
            requestAnimationFrame(() => sidebar.classList.remove('translate-x-full'));
            document.body.classList.add('overflow-hidden');
        }

        function closeSupplierNotifications() {
            document.getElementById('supplier-notification-sidebar').classList.add('translate-x-full');
            document.getElementById('supplier-notification-overlay').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') closeSupplierNotifications();
        });
    </script>
@endsection
