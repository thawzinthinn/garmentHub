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
                class="inline-flex items-center gap-2 text-sm font-semibold text-purple-700 hover:text-purple-900">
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
                        <p class="text-sm font-semibold text-purple-700">{{ $data->plan_number }}</p>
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
                    <div class="h-2.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-purple-600" style="width: {{ $progress }}%"></div></div>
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
                                    <span class="font-medium text-slate-700">{{ $material['name'] ?? 'Material' }}</span>
                                    <span class="text-slate-600">{{ number_format((float) ($material['quantity'] ?? 0), 3) }} {{ $material['unit'] ?? '' }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>

            @if ($materialUsage && (int) auth()->id() === (int) $data->employee_id)
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Record material usage</h2>
                        <p class="mt-1 text-sm text-slate-600">Manually record each material used for this plan. When a matching stock item exists, its balance is reduced automatically.</p>
                    </div>

                    @if (count($materialUsage['materials']))
                        <div class="mt-5 space-y-4">
                            @foreach ($materialUsage['materials'] as $material)
                                @php
                                    $remainingRequired = (float) $material['remaining'];
                                    $stockAvailable = $material['stock_available'];
                                @endphp
                                <article class="rounded-xl border border-slate-200 p-4 sm:p-5">
                                    <div class="grid gap-3 sm:grid-cols-3">
                                        <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Material</p><p class="mt-1 font-semibold text-slate-900">{{ $material['name'] ?? 'Material' }}</p></div>
                                        <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Required</p><p class="mt-1 font-medium text-slate-800">{{ number_format((float) $material['required'], 3) }} {{ $material['unit'] }}</p></div>
                                        <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Used / Remaining</p><p class="mt-1 font-medium text-slate-800">{{ number_format((float) $material['used'], 3) }} used · {{ number_format($remainingRequired, 3) }} remaining</p></div>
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
                                        <p class="mt-2 text-xs text-amber-800">You can still save a manual usage record. Without a matching stock balance, the record cannot change inventory quantity.</p>
                                    @endif

                                    @if ($remainingRequired > 0)
                                        <form method="POST" action="{{ route('role.production-plans.material-usage', ['roleSlug' => request()->route('roleSlug'), 'plan' => $data->id]) }}" class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1.3fr_auto] lg:items-end">
                                            @csrf
                                            <input type="hidden" name="material_index" value="{{ $material['index'] }}">
                                            <label><span class="mb-1 block text-xs font-semibold text-slate-600">Quantity used ({{ $material['unit'] }})</span><input type="number" name="quantity" min="0.001" max="{{ $remainingRequired }}" step="0.001" value="{{ (string) old('material_index') === (string) $material['index'] ? old('quantity') : '' }}" required placeholder="Up to {{ number_format($remainingRequired, 3) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100"></label>
                                            <label><span class="mb-1 block text-xs font-semibold text-slate-600">Used date</span><input type="date" name="used_on" value="{{ (string) old('material_index') === (string) $material['index'] ? old('used_on', now()->toDateString()) : now()->toDateString() }}" max="{{ now()->toDateString() }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100"></label>
                                            <label><span class="mb-1 block text-xs font-semibold text-slate-600">Notes</span><input type="text" name="notes" value="{{ (string) old('material_index') === (string) $material['index'] ? old('notes') : '' }}" maxlength="1000" placeholder="Optional usage note" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100"></label>
                                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-purple-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-purple-800"><x-icon name="clipboard-check" class="h-4 w-4" />Record usage</button>
                                        </form>
                                    @else
                                        <p class="mt-4 rounded-lg bg-emerald-50 px-3 py-2 text-sm font-medium text-emerald-700">Required quantity fully recorded.</p>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">This production plan has no required materials.</p>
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

            @if ((int) auth()->id() === (int) $data->employee_id)
                <section class="rounded-2xl border border-purple-100 bg-purple-50/60 p-6 sm:p-8">
                    <h2 class="font-bold text-slate-900">Record daily output</h2>
                    <p class="mt-1 text-sm text-slate-600">Log finished units for today or a future work date. You can record up to {{ number_format($remaining) }} more pieces.</p>
                    @if ($remaining > 0)
                        <form method="POST" action="{{ route('role.production-plans.daily-output', ['roleSlug' => request()->route('roleSlug'), 'plan' => $data->id]) }}" class="mt-5 grid gap-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                            @csrf
                            <label><span class="mb-1.5 block text-sm font-semibold text-slate-700">Work date</span><input type="date" name="work_date" value="{{ old('work_date', now()->toDateString()) }}" min="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100"></label>
                            <label><span class="mb-1.5 block text-sm font-semibold text-slate-700">Quantity completed</span><input type="number" name="quantity_completed" value="{{ old('quantity_completed') }}" min="1" max="{{ $remaining }}" required placeholder="Up to {{ $remaining }} pcs" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-100"></label>
                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-700 px-5 py-3 text-sm font-semibold text-white hover:bg-purple-800"><x-icon name="clipboard-check" class="h-4 w-4" />Save daily output</button>
                        </form>
                    @else
                        <div class="mt-4 rounded-xl border border-emerald-200 bg-white p-4 text-sm font-medium text-emerald-800">This production plan has reached its planned quantity.</div>
                    @endif
                </section>
            @endif
        </div>
    </div>
@endsection
