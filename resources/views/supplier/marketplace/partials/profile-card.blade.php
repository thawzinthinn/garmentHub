@php
    $supplierUser = $supplier->user;
    $supplierAddress = $supplierUser?->addresses?->first();
    $contactAddress = $supplierAddress
        ? collect([
            $supplierAddress->building_name,
            $supplierAddress->unit_number,
            $supplierAddress->address_line_1,
            $supplierAddress->address_line_2,
            $supplierAddress->street?->name,
            $supplierAddress->ward?->name,
            $supplierAddress->township?->name,
            $supplierAddress->district?->name,
            $supplierAddress->state?->name,
            $supplierAddress->country?->name,
            $supplierAddress->postal_code,
        ])->filter()->implode(', ')
        : null;
    $profileImage = $supplierUser?->profileImage()
        ? route('supplier.profile-image', ['user' => $supplierUser])
        : null;
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-950/[0.08]">
    <div class="relative isolate overflow-hidden bg-gradient-to-br from-blue-50 via-white to-indigo-50 px-5 py-5">
        <div class="pointer-events-none absolute -right-10 -top-14 -z-10 h-40 w-40 rounded-full bg-blue-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-16 left-1/3 -z-10 h-32 w-32 rounded-full bg-indigo-200/30 blur-3xl"></div>

        <div class="flex items-center gap-3.5">
            @if ($profileImage)
                <img src="{{ $profileImage }}" alt="{{ __(':supplier profile photo', ['supplier' => $supplier->supplier_name]) }}" class="h-14 w-14 shrink-0 rounded-2xl border border-white object-cover shadow-md shadow-blue-900/10 ring-1 ring-blue-100">
            @else
                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white bg-gradient-to-br from-blue-50 to-indigo-100 text-xl font-bold text-blue-700 shadow-md shadow-blue-900/10 ring-1 ring-blue-100" aria-hidden="true">{{ strtoupper(substr($supplier->supplier_name, 0, 1)) }}</span>
            @endif

            <div class="min-w-0 flex-1">
                <div class="flex min-w-0 items-center justify-between gap-2">
                    <h3 class="min-w-0 truncate text-lg font-bold tracking-tight text-slate-900">{{ $supplier->supplier_name }}</h3>
                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-blue-100 bg-white/80 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-blue-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        {{ __('Supplier') }}
                    </span>
                </div>
                @if ($supplier->user?->name)
                    <p class="mt-1 truncate text-sm text-slate-500">{{ $supplier->user->name }}</p>
                @elseif ($supplier->supplier_code)
                    <p class="mt-1 truncate text-xs font-medium uppercase tracking-wide text-slate-500">{{ __('Supplier code') }} &middot; {{ $supplier->supplier_code }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="flex flex-1 flex-col px-5 pb-5 pt-4">
        <p class="min-h-12 text-sm leading-6 text-slate-600">{{ $supplier->description ?: __('This supplier has not added a business description yet.') }}</p>

        @if ($supplierUser?->phone || $supplierUser?->email || $contactAddress)
            <div class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-sm text-slate-600">
                @if ($supplierUser?->phone)
                    <p><span class="font-medium text-slate-700">{{ __('Phone') }}:</span> <a class="break-all hover:text-blue-700" href="tel:{{ $supplierUser->phone }}">{{ $supplierUser->phone }}</a></p>
                @endif
                @if ($supplierUser?->email)
                    <p><span class="font-medium text-slate-700">{{ __('Email') }}:</span> <a class="break-all hover:text-blue-700" href="mailto:{{ $supplierUser->email }}">{{ $supplierUser->email }}</a></p>
                @endif
                @if ($contactAddress)
                    <p><span class="font-medium text-slate-700">{{ __('Address') }}:</span> {{ $contactAddress }}</p>
                @endif
            </div>
        @endif

        <div class="mt-auto border-t border-slate-100 pt-5">
            <div class="mb-4 flex items-center justify-between gap-3">
                <span class="inline-flex items-center gap-2 text-sm text-slate-500">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-700" aria-hidden="true">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M3 4a1 1 0 0 1 1-1h5v5H3V4Zm8-1h5a1 1 0 0 1 1 1v5h-6V3ZM3 10h6v7H4a1 1 0 0 1-1-1v-6Zm8 0h6v6a1 1 0 0 1-1 1h-5v-7Z" />
                        </svg>
                    </span>
                    {{ trans_choice(':count material listing|:count material listings', $supplier->material_listings_count ?? 0, ['count' => $supplier->material_listings_count ?? 0]) }}
                </span>
                @if ($supplier->supplier_code && $supplier->user?->name)
                    <span class="truncate text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ $supplier->supplier_code }}</span>
                @endif
            </div>

            <a href="{{ route('materials.public', ['q' => $supplier->supplier_name]) }}" class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#005BFF] px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-blue-600/25 transition hover:bg-[#0047CC] focus:outline-none focus:ring-2 focus:ring-[#005BFF] focus:ring-offset-2" style="color: #fff !important">
                {{ __('View supplier materials') }}
                <span class="transition-transform group-hover:translate-x-1" style="color: #fff !important" aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</article>
