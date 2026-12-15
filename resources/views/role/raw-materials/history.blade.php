@extends('layouts.app')

@section('title', 'Stock Movement History')

@section('content')
    @php($selectedMaterial = !empty($filters['material']) ? collect($materials)->firstWhere('id', (int) $filters['material']) : null)
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <a href="{{ route('role.raw-materials.index', ['roleSlug' => $roleSlug]) }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-violet-700 transition hover:text-violet-900 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Back to Raw Materials
        </a>

        <header
            class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-7">
            <div>
                <p class="text-sm font-semibold text-violet-700">Inventory management</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    {{ $selectedMaterial ? $selectedMaterial['name'] . ' history' : 'Stock movement history' }}
                </h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-600">
                    @if ($selectedMaterial)
                        Accepted deliveries for {{ $selectedMaterial['name'] }}, newest first. Review accepted and rejected quantities and the stock balance after each receipt.
                    @else
                        Accepted deliveries across all materials, newest first. Search by material, supplier, or transfer reference.
                    @endif
                </p>
            </div>

            <div class="shrink-0 rounded-xl border border-violet-100 bg-violet-50 px-5 py-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-violet-700">Matching movements</p>
                <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900">
                    {{ number_format($history->total()) }}
                </p>
            </div>
        </header>

        {{-- Single search bar --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <form method="GET" action="{{ $selectedMaterial ? route('role.raw-materials.history', ['roleSlug' => $roleSlug, 'material' => $selectedMaterial['id']]) : route('role.raw-materials.history.all', ['roleSlug' => $roleSlug]) }}"
                class="flex flex-col gap-2 sm:flex-row">
                <label for="stock-history-search" class="sr-only">Search stock movements</label>

                <div class="relative min-w-0 flex-1">
                    <x-icon name="search"
                        class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />

                    <input id="stock-history-search" type="search" name="search" value="{{ $filters['search'] }}"
                        placeholder="Search material, supplier, or transfer reference..."
                        class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-10 pr-4 text-sm text-slate-800 placeholder:text-slate-400 transition focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-100">
                </div>

                <button type="submit"
                    class="inline-flex min-h-[46px] items-center justify-center rounded-xl bg-violet-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-violet-800 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2">
                    Search
                </button>

                @if (!empty($filters['search']))
                    <a href="{{ $selectedMaterial ? route('role.raw-materials.history', ['roleSlug' => $roleSlug, 'material' => $selectedMaterial['id']]) : route('role.raw-materials.history.all', ['roleSlug' => $roleSlug]) }}"
                        class="inline-flex min-h-[46px] items-center justify-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2">
                        Clear
                    </a>
                @endif
            </form>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div
                class="flex flex-col gap-1 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="font-semibold text-slate-900">{{ $selectedMaterial ? $selectedMaterial['name'] . ' stock movements' : 'Accepted stock movements' }}</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ $selectedMaterial ? 'Each accepted receipt for this material is listed separately with its resulting balance.' : 'Each material receipt is listed separately with its resulting balance.' }}
                    </p>
                </div>

                @if ($history->total() > 0)
                    <p class="text-sm tabular-nums text-slate-500">
                        Showing {{ $history->firstItem() }}–{{ $history->lastItem() }} of {{ $history->total() }}
                    </p>
                @endif
            </div>

            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[980px] text-left text-sm">
                    <caption class="sr-only">Stock movements across all materials</caption>

                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="whitespace-nowrap px-5 py-3 font-semibold">Date</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Material</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Transfer</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Supplier</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Accepted</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Rejected</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Balance after receipt</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($history as $movement)
                            @php($receivedAt = \Illuminate\Support\Carbon::parse($movement['received_at'], 'UTC')->timezone('Asia/Yangon'))

                            <tr class="transition-colors hover:bg-slate-50/80">
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                    <time datetime="{{ $receivedAt->toIso8601String() }}">
                                        {{ $receivedAt->format('M j, Y') }}
                                        <span class="mt-0.5 block text-xs text-slate-500">
                                            {{ $receivedAt->format('g:i A') }}
                                        </span>
                                    </time>
                                </td>

                                <td class="px-5 py-4">
                                    <a href="{{ route('role.raw-materials.history', ['roleSlug' => $roleSlug, 'material' => $movement['material_id']]) }}"
                                        class="font-semibold text-violet-800 hover:underline">
                                        {{ $movement['material'] }}
                                    </a>
                                    <span class="mt-0.5 block text-xs text-slate-500">{{ $movement['unit'] }}</span>
                                </td>

                                <td class="px-5 py-4 font-medium text-slate-700">
                                    {{ $movement['reference'] }}
                                    <span class="mt-1 block text-xs font-medium text-violet-700">{{ $movement['movement_type'] ?? 'Goods receipt' }}</span>
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $movement['supplier'] }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="font-semibold tabular-nums text-emerald-700">
                                        +{{ number_format($movement['accepted_quantity'], 3) }} {{ $movement['unit'] }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                    @if ($movement['rejected_quantity'] > 0)
                                        {{ number_format($movement['rejected_quantity'], 3) }} {{ $movement['unit'] }}
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-700">
                                    @if ($movement['previous_stock'] !== null && $movement['new_stock'] !== null)
                                        <span class="tabular-nums">
                                            {{ number_format($movement['previous_stock'], 3) }}
                                        </span>
                                        <span class="mx-1 text-slate-400" aria-hidden="true">→</span>
                                        <span class="font-semibold tabular-nums text-slate-900">
                                            {{ number_format($movement['new_stock'], 3) }} {{ $movement['unit'] }}
                                        </span>
                                    @else
                                        <span class="text-slate-500">Balance unavailable</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-14 text-center">
                                    <span
                                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                        <x-icon name="activity" class="h-6 w-6" />
                                    </span>

                                    <p class="mt-4 font-semibold text-slate-900">
                                        {{ !empty($filters['search']) ? 'No matching stock movements' : 'No accepted deliveries yet' }}
                                    </p>

                                    <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500">
                                        {{ !empty($filters['search']) ? 'Try another search term or clear your search.' : 'Accepted supplier deliveries will appear here after goods receiving is recorded.' }}
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile layout --}}
            <div class="divide-y divide-slate-100 md:hidden">
                @forelse ($history as $movement)
                    @php($receivedAt = \Illuminate\Support\Carbon::parse($movement['received_at'], 'UTC')->timezone('Asia/Yangon'))

                    <article class="space-y-3 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <a href="{{ route('role.raw-materials.history', ['roleSlug' => $roleSlug, 'material' => $movement['material_id']]) }}"
                                    class="font-semibold text-violet-800 hover:underline">
                                    {{ $movement['material'] }}
                                </a>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ $movement['movement_type'] ?? 'Goods receipt' }} · {{ $movement['reference'] }} · {{ $movement['supplier'] }}
                                </p>
                            </div>

                            <time class="shrink-0 text-right text-xs text-slate-500"
                                datetime="{{ $receivedAt->toIso8601String() }}">
                                {{ $receivedAt->format('M j, Y') }}
                                <span class="mt-0.5 block">{{ $receivedAt->format('g:i A') }}</span>
                            </time>
                        </div>

                        <div class="grid grid-cols-2 gap-3 rounded-xl bg-slate-50 p-3 text-sm">
                            <div>
                                <p class="text-xs text-slate-500">Accepted</p>
                                <p class="mt-0.5 font-semibold tabular-nums text-emerald-700">
                                    +{{ number_format($movement['accepted_quantity'], 3) }} {{ $movement['unit'] }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Rejected</p>
                                <p class="mt-0.5 font-medium tabular-nums text-slate-700">
                                    {{ number_format($movement['rejected_quantity'], 3) }} {{ $movement['unit'] }}
                                </p>
                            </div>

                            <div class="col-span-2">
                                <p class="text-xs text-slate-500">Balance after receipt</p>

                                @if ($movement['previous_stock'] !== null && $movement['new_stock'] !== null)
                                    <p class="mt-0.5 font-semibold tabular-nums text-slate-900">
                                        {{ number_format($movement['previous_stock'], 3) }}
                                        →
                                        {{ number_format($movement['new_stock'], 3) }} {{ $movement['unit'] }}
                                    </p>
                                @else
                                    <p class="mt-0.5 text-slate-500">Balance unavailable</p>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="px-5 py-14 text-center">
                        <span
                            class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                            <x-icon name="activity" class="h-6 w-6" />
                        </span>

                        <p class="mt-4 font-semibold text-slate-900">
                            {{ !empty($filters['search']) ? 'No matching stock movements' : 'No accepted deliveries yet' }}
                        </p>

                        <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500">
                            {{ !empty($filters['search']) ? 'Try another search term or clear your search.' : 'Accepted supplier deliveries will appear here after goods receiving is recorded.' }}
                        </p>
                    </div>
                @endforelse
            </div>

            @if ($history->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $history->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
