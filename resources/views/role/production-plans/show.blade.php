@extends('layouts.app')

@section('title', 'Production Plan Details')

@section('content')
    @php
        $completed = (int) ($data->daily_outputs_sum_quantity_completed ?? 0);
        $target = (int) $data->quantity;
        $remaining = max(0, $target - $completed);
        $progress = $target > 0 ? min(100, (int) round($completed * 100 / $target)) : 0;
        $materials = is_array($data->materials) ? $data->materials : (json_decode($data->materials ?? '[]', true) ?: []);
    @endphp

    <div class="min-h-screen space-y-6 bg-slate-50/50 p-4 sm:p-6 lg:p-8">
        <div class="mx-auto max-w-5xl space-y-6">
            <a href="{{ route('role.module', ['roleSlug' => request()->route('roleSlug'), 'module' => 'production-tasks']) }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900">
                <x-icon name="arrow-left" class="h-4 w-4" /> Back to Production Plans
            </a>

            @if (session('status'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">{{ $errors->first() }}</div>
            @endif

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-blue-700">{{ $data->plan_number }}</p>
                        <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $data->product_name }}</h1>
                        <p class="mt-2 text-sm text-slate-500">Production plan assigned to you by your business owner.</p>
                    </div>
                    <span class="inline-flex w-fit rounded-full bg-blue-50 px-3 py-1.5 text-sm font-semibold text-blue-700">{{ str($data->status)->replace('_', ' ')->title() }}</span>
                </div>

                <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-medium uppercase tracking-wide text-slate-500">Planned quantity</p><p class="mt-2 text-lg font-bold text-slate-900">{{ number_format($target) }} pcs</p></div>
                    <div class="rounded-xl bg-emerald-50 p-4"><p class="text-xs font-medium uppercase tracking-wide text-emerald-700">Completed quantity</p><p class="mt-2 text-lg font-bold text-emerald-800">{{ number_format($completed) }} pcs</p></div>
                    <div class="rounded-xl bg-amber-50 p-4"><p class="text-xs font-medium uppercase tracking-wide text-amber-700">Remaining quantity</p><p class="mt-2 text-lg font-bold text-amber-800">{{ number_format($remaining) }} pcs</p></div>
                    <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-medium uppercase tracking-wide text-slate-500">Start date</p><p class="mt-2 text-lg font-bold text-slate-900">{{ $data->start_date?->format('M j, Y') ?? '—' }}</p></div>
                    <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-medium uppercase tracking-wide text-slate-500">Expected completion</p><p class="mt-2 text-lg font-bold text-slate-900">{{ $data->expected_completion_date?->format('M j, Y') ?? '—' }}</p></div>
                </div>

                <div class="mt-6">
                    <div class="mb-2 flex justify-between text-sm"><span class="font-medium text-slate-700">Overall progress</span><span class="font-semibold text-slate-700">{{ $progress }}%</span></div>
                    <div class="h-2.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-blue-600" style="width: {{ $progress }}%"></div></div>
                </div>

                @if ($data->instructions)
                    <div class="mt-7 border-t border-slate-100 pt-6"><h2 class="font-semibold text-slate-900">Production instructions</h2><p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $data->instructions }}</p></div>
                @endif

                @if ($materials)
                    <div class="mt-7 border-t border-slate-100 pt-6">
                        <h2 class="font-semibold text-slate-900">Required materials</h2>
                        <div class="mt-3 divide-y divide-slate-100 rounded-xl border border-slate-200">
                            @foreach ($materials as $material)
                                <div class="flex items-center justify-between gap-4 px-4 py-3 text-sm">
                                    <span class="font-medium text-slate-700">{{ $material['name'] ?? 'Material' }} @if(!empty($material['size']) || !empty($material['color']))<span class="mt-1 block text-xs font-normal text-slate-500">@if(!empty($material['size']))Size: {{ $material['size'] }} @endif @if(!empty($material['color']))Color: {{ $material['color'] }}@endif</span>@endif</span>
                                    <span class="text-slate-600">{{ number_format((float) ($material['quantity'] ?? 0), 3) }} {{ $material['unit'] ?? '' }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>

            @if ((int) auth()->id() === (int) $data->employee_id)
                @if ($remaining > 0)
                <form method="POST" action="{{ route('role.production-plans.progress', ['roleSlug' => request()->route('roleSlug'), 'plan' => $data->id]) }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    @csrf
                    <div class="border-b border-slate-100 bg-slate-50/60 px-6 py-5 sm:px-8">
                        <h2 class="text-lg font-bold text-slate-900">Production entry</h2>
                        <p class="mt-1 text-sm text-slate-600">Record material usage, daily output, or both. You can save either section on its own.</p>
                    </div>
                    <div class="divide-y divide-slate-100">
                    @if ($materialUsage)
                <section class="px-6 py-6 sm:px-8">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Material usage</h2>
                        <p class="mt-1 text-sm text-slate-600">Required is the total material assigned to this production plan. Enter the amount used today; matching raw material stock will be reduced when you save.</p>
                    </div>

                    @if (count($materialUsage['materials']))
                        <div class="mt-5 space-y-4">
                            @foreach ($materialUsage['materials'] as $material)
                                @php
                                    $remainingRequired = (float) $material['remaining'];
                                    $stockAvailable = $material['stock_available'];
                                @endphp
                                <article class="rounded-xl border border-slate-200 p-4 sm:p-5">
                                    <div class="grid gap-4 sm:grid-cols-3">
                                        <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Material</p><p class="mt-1 font-semibold text-slate-900">{{ $material['name'] ?? 'Material' }}</p></div>
                                        <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Required for full plan</p><p class="mt-1 font-medium text-slate-800">{{ number_format((float) $material['required'], 3) }} {{ $material['unit'] }}</p></div>
                                        <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Plan total used / remaining</p><p class="mt-1 font-medium text-slate-800">{{ number_format((float) $material['used'], 3) }} used · {{ number_format($remainingRequired, 3) }} remaining</p></div>
                                    </div>

                                    <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                                        @if ($stockAvailable === null)
                                            <span class="rounded-full bg-amber-50 px-2.5 py-1 font-medium text-amber-800">No matching stock balance</span>
                                        @else
                                            <span class="rounded-full bg-slate-100 px-2.5 py-1 font-medium text-slate-600">Business stock: {{ number_format((float) $stockAvailable, 3) }} {{ $material['unit'] }}</span>
                                            @if ($stockAvailable <= (float) ($material['reorder_level'] ?? 0))
                                                <span class="rounded-full bg-amber-50 px-2.5 py-1 font-semibold text-amber-700">Low stock</span>
                                            @endif
                                        @endif
                                    </div>

                                    @if ($stockAvailable === null)
                                        <p class="mt-2 text-xs text-amber-800">No stock item matches this plan material name and unit. Select the correct business stock item below; its unit must match the planned material.</p>
                                        <label class="mt-3 block max-w-xl text-xs font-semibold text-slate-600">Business stock item to deduct
                                            <select name="stock_material[{{ $material['index'] }}]" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900">
                                                <option value="">Select a stock item</option>
                                                @foreach ($material['stock_options'] as $stockOption)
                                                    <option value="{{ $stockOption['id'] }}" @selected((string) old('stock_material.' . $material['index'], '') === (string) $stockOption['id'])>{{ $stockOption['name'] }} · {{ $stockOption['unit'] }} · {{ number_format($stockOption['total_stock'], 3) }} available</option>
                                                @endforeach
                                            </select>
                                        </label>
                                    @endif

                                    @if ($remainingRequired > 0)
                                        <label class="mt-4 block max-w-sm"><span class="mb-1 block text-xs font-semibold text-slate-600">Used today ({{ $material['unit'] }})</span><input type="number" name="material_usage[{{ $material['index'] }}]" min="0" max="{{ $remainingRequired }}" step="0.001" value="{{ old('material_usage.' . $material['index'], '0') }}" @disabled($remainingRequired <= 0) placeholder="0" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"></label>
                                    @else
                                        <p class="mt-4 rounded-lg bg-emerald-50 px-3 py-2 text-sm font-medium text-emerald-700">Required quantity fully recorded.</p>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">This production plan has no required materials.</p>
                    @endif

                    @if (count($materialUsage['materials']))
                        <div class="mt-5 grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2 lg:grid-cols-3">
                            <label>
                                <span class="mb-1.5 block text-xs font-semibold text-slate-600">Material use date</span>
                                <input type="date" name="used_on" value="{{ old('used_on', now()->toDateString()) }}" max="{{ now()->toDateString() }}"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            </label>
                            <label>
                                <span class="mb-1.5 block text-xs font-semibold text-slate-600">Usage notes <span class="font-normal text-slate-400">(optional)</span></span>
                                <input type="text" name="notes" value="{{ old('notes') }}" maxlength="1000" placeholder="Add a note"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            </label>
                            @if ($remaining > 0)
                                <input type="hidden" name="work_date" value="{{ now()->toDateString() }}">
                                <label>
                                    <span class="mb-1.5 block text-xs font-semibold text-slate-600">Quantity completed</span>
                                    <input type="number" name="quantity_completed" value="{{ old('quantity_completed') }}" min="1" max="{{ $remaining }}" placeholder="Up to {{ $remaining }} pcs"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                                </label>
                            @endif
                        </div>
                    @endif

                    @if (count($materialUsage['history']))
                        <div class="mt-6 border-t border-slate-100 pt-5">
                            <h3 class="font-semibold text-slate-900">Usage history</h3>
                            <div class="mt-3 overflow-x-auto rounded-xl border border-slate-200">
                                <table class="w-full min-w-[620px] text-left text-sm">
                                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-4 py-3">Material</th><th class="px-4 py-3">Quantity used</th><th class="px-4 py-3">Used date</th><th class="px-4 py-3">Notes</th></tr></thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($materialUsage['history'] as $entry)
                                            <tr><td class="px-4 py-3 font-medium text-slate-800">{{ $entry['material_name'] }}</td><td class="px-4 py-3 text-slate-700">{{ number_format((float) $entry['quantity_used'], 3) }} {{ $entry['unit'] }}</td><td class="px-4 py-3 text-slate-600">{{ \Illuminate\Support\Carbon::parse($entry['used_on'])->format('M j, Y') }}</td><td class="px-4 py-3 text-slate-600">{{ $entry['notes'] ?: '—' }}</td></tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </section>
            @endif

                @if ($remaining > 0 && (! $materialUsage || count($materialUsage['materials']) === 0))
                    <section class="px-6 py-6 sm:px-8">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <input type="hidden" name="work_date" value="{{ now()->toDateString() }}">
                            <label>
                                <span class="mb-1.5 block text-xs font-semibold text-slate-600">Quantity completed</span>
                                <input type="number" name="quantity_completed" value="{{ old('quantity_completed') }}" min="1" max="{{ $remaining }}" placeholder="Up to {{ $remaining }} pcs"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            </label>
                        </div>
                    </section>
                @endif
                    </div>
                <div class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50/60 px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                    <p class="text-sm text-slate-500">Enter at least one material quantity or a daily output.</p>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <x-icon name="clipboard-check" class="h-4 w-4" />Save production entry
                    </button>
                </div>
                </form>
                @else
                    <section class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6 shadow-sm sm:p-8">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-lg font-bold text-emerald-900">Production plan completed</h2>
                                <p class="mt-1 text-sm text-emerald-800">The full target of {{ number_format($target) }} pieces has been completed.</p>
                            </div>
                            @if ($data->finished_goods_transferred_at)
                                @php($transferStatus = $data->finished_goods_transfer_status ?: 'pending')
                                <span @class([
                                    'inline-flex w-fit rounded-full bg-white px-3 py-2 text-sm font-semibold',
                                    'text-amber-700' => $transferStatus === 'pending',
                                    'text-emerald-700' => $transferStatus === 'accepted',
                                    'text-rose-700' => $transferStatus === 'rejected',
                                ])>{{ ucfirst($transferStatus) }} by business owner</span>
                            @else
                                <form method="POST" action="{{ route('role.finished-goods.transfer', ['roleSlug' => request()->route('roleSlug'), 'plan' => $data->id]) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-emerald-800">Transfer finished goods to owner</button>
                                </form>
                            @endif
                        </div>
                    </section>
                @endif
            @endif
        </div>
    </div>
@endsection
