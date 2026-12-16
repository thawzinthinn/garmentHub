@php
    $supplierUser = $supplier->user;
    $profileImage = $supplierUser?->profileImage()
        ? route('supplier.profile-image', ['user' => $supplierUser])
        : null;
@endphp

<article class="group flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-violet-200 hover:shadow-lg sm:p-6">
    <div class="flex items-center gap-4">
        @if ($profileImage)
            <img src="{{ $profileImage }}" alt="{{ __(':supplier profile photo', ['supplier' => $supplier->supplier_name]) }}" class="h-16 w-16 rounded-2xl object-cover ring-1 ring-slate-200">
        @else
            <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-100 text-2xl font-bold text-violet-800" aria-hidden="true">{{ strtoupper(substr($supplier->supplier_name, 0, 1)) }}</span>
        @endif
        <div class="min-w-0">
            <h3 class="truncate text-xl font-bold text-slate-900">{{ $supplier->supplier_name }}</h3>
            @if ($supplier->supplier_code)
                <p class="mt-0.5 text-xs font-medium uppercase tracking-wide text-slate-400">{{ __('Supplier code') }} &middot; {{ $supplier->supplier_code }}</p>
            @endif
        </div>
    </div>

    <p class="mt-4 line-clamp-2 min-h-10 text-sm leading-5 text-slate-600">{{ $supplier->description ?: __('This supplier has not added a business description yet.') }}</p>

    <div class="mt-4 flex items-center justify-between gap-3 border-t border-slate-100 pt-3">
        <span class="text-sm text-slate-500">{{ trans_choice(':count material listing|:count material listings', $supplier->material_listings_count ?? 0, ['count' => $supplier->material_listings_count ?? 0]) }}</span>
        <a href="{{ route('materials.public', ['q' => $supplier->supplier_name]) }}" class="shrink-0 text-sm font-semibold text-violet-700 transition group-hover:text-violet-900">{{ __('View materials') }} <span aria-hidden="true">&rarr;</span></a>
    </div>
</article>
