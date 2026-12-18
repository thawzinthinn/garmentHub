@extends('layouts.app')

@section('title', 'Employee Wage Notebook')

@section('content')
    @php
        $wages = $wages ?? [];
        $total = array_sum(array_column($wages, 'amount'));
        $thisMonth = collect($wages)->filter(fn ($entry) => \Illuminate\Support\Carbon::parse($entry['date'])->isCurrentMonth())->sum('amount');
    @endphp
    <div x-data="{ showRecordForm: {{ $errors->any() ? 'true' : 'false' }}, editingId: null }" class="mx-auto max-w-7xl space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">Employee Wage Notebook</h1>
                <p class="mt-1 text-sm text-slate-500">Record wage payments and keep a dated ledger for each employee.</p>
            </div>
            <button type="button" @click="showRecordForm = !showRecordForm" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-800">
                <x-icon name="plus" class="h-4 w-4" />
                <span x-text="showRecordForm ? 'Close Entry Form' : 'Record Wage'"></span>
            </button>
        </div>

        @if (session('status') || session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('status') ?? session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}</div>
        @endif

        <div x-show="!showRecordForm" x-cloak class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Entries this month</p><p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($thisMonth, 2) }}</p></div>
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">All recorded wages</p><p class="mt-2 text-2xl font-bold text-blue-800">{{ number_format($total, 2) }}</p></div>
        </div>

        <div class="grid gap-6" :class="showRecordForm ? 'xl:grid-cols-[minmax(320px,0.8fr)_minmax(0,1.6fr)]' : 'grid-cols-1'">
            <section x-show="showRecordForm" x-cloak x-transition class="h-fit rounded-2xl border border-blue-100 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                    <span class="rounded-xl bg-blue-50 p-2.5 text-blue-700"><x-icon name="notebook-pen" class="h-5 w-5" /></span>
                    <div><h2 class="font-bold text-slate-900">New wage entry</h2><p class="mt-0.5 text-xs text-slate-500">Write a payment into the ledger.</p></div>
                </div>
                <form method="POST" action="{{ route('role.employee-wages.store', ['roleSlug' => request()->route('roleSlug')]) }}" class="space-y-4">
                    @csrf
                    <label class="block"><span class="mb-1.5 block text-sm font-semibold text-slate-700">Employee</span><select required name="employee_id" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm outline-none focus:border-blue-500"><option value="">Choose employee</option>@foreach (($employees ?? []) as $employee)<option value="{{ $employee['id'] }}" @selected(old('employee_id') == $employee['id'])>{{ $employee['name'] }}</option>@endforeach</select></label>
                    <label class="block"><span class="mb-1.5 block text-sm font-semibold text-slate-700">Payment date</span><input required type="date" max="{{ now()->toDateString() }}" name="work_date" value="{{ old('work_date', now()->toDateString()) }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-blue-500"></label>
                    <label class="block"><span class="mb-1.5 block text-sm font-semibold text-slate-700">Amount</span><div class="flex"><input required type="number" min="0.01" step="0.01" name="amount" value="{{ old('amount') }}" placeholder="0.00" class="w-full rounded-l-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-blue-500"><span class="rounded-r-xl border border-l-0 border-slate-200 bg-slate-50 px-3 py-3 text-sm text-slate-500">MMK</span></div></label>
                    <label class="block"><span class="mb-1.5 block text-sm font-semibold text-slate-700">Note <span class="font-normal text-slate-400">(optional)</span></span><textarea name="notes" rows="3" maxlength="2000" placeholder="Work period, advance, overtime, or other details..." class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-blue-500">{{ old('notes') }}</textarea></label>
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-800"><x-icon name="plus" class="h-4 w-4" />Save notebook entry</button>
                </form>
            </section>

            <section class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-5"><h2 class="font-bold text-slate-900">Wage history</h2><p class="mt-1 text-sm text-slate-500">Manually recorded employee wage entries.</p></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm"
                        :class="showRecordForm ? 'min-w-[640px]' : 'min-w-[860px]'">
                        <thead class="bg-blue-50/60 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Date</th>
                                <th class="px-5 py-3.5">Employee</th>
                                <th class="px-5 py-3.5">Note</th>
                                <th class="px-5 py-3.5 text-right">Amount (MMK)</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th x-show="!showRecordForm" class="px-5 py-3.5">Response date</th>
                                <th x-show="!showRecordForm" class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($wages as $entry)
                                <tr class="hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ \Illuminate\Support\Carbon::parse($entry['date'])->format('d M Y') }}</td>
                                    <td class="px-5 py-4 font-semibold text-slate-800">{{ $entry['employee'] }}</td>
                                    <td class="max-w-xs px-5 py-4 text-slate-500">{{ $entry['notes'] ?: '—' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-bold text-slate-900">{{ number_format($entry['amount'], 2) }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($entry['accepted_at'] ?? null)
                                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Accepted</span>
                                        @else
                                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Awaiting response</span>
                                        @endif
                                    </td>
                                    <td x-show="!showRecordForm" class="whitespace-nowrap px-5 py-4 text-slate-600">{{ ($entry['accepted_at'] ?? null) ? \Illuminate\Support\Carbon::parse($entry['accepted_at'])->format('d M Y, H:i') : '—' }}</td>
                                    <td x-show="!showRecordForm" class="whitespace-nowrap px-5 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button type="button" @click="editingId = {{ $entry['id'] }}"
                                                class="neutral-action rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 hover:bg-slate-50">Edit</button>
                                            <form method="POST" action="{{ route('role.employee-wages.destroy', ['roleSlug' => request()->route('roleSlug'), 'entry' => $entry['id']]) }}"
                                                onsubmit="return confirm('Delete this wage entry?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="neutral-action rounded-lg border border-rose-600 bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:border-rose-700 hover:bg-rose-700">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <tr x-show="editingId === {{ $entry['id'] }}" x-cloak class="bg-slate-50">
                                    <td :colspan="showRecordForm ? 5 : 7" class="px-5 py-4">
                                        <form method="POST" action="{{ route('role.employee-wages.update', ['roleSlug' => request()->route('roleSlug'), 'entry' => $entry['id']]) }}"
                                            class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                                            @csrf
                                            @method('PUT')
                                            <select name="employee_id" required class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
                                                @foreach (($employees ?? []) as $employee)
                                                    <option value="{{ $employee['id'] }}" @selected($entry['employee_id'] == $employee['id'])>{{ $employee['name'] }}</option>
                                                @endforeach
                                            </select>
                                            <input type="date" name="work_date" required max="{{ now()->toDateString() }}" value="{{ $entry['date'] }}"
                                                class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                            <input type="number" name="amount" required min="0.01" step="0.01" value="{{ $entry['amount'] }}"
                                                class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                            <input type="text" name="notes" maxlength="2000" value="{{ $entry['notes'] }}" placeholder="Note"
                                                class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                            <div class="flex gap-2">
                                                <button type="submit" class="rounded-lg bg-blue-700 px-3 py-2 text-xs font-semibold text-white">Save</button>
                                                <button type="button" @click="editingId = null"
                                                    class="cancel-button rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600">Cancel</button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td :colspan="showRecordForm ? 5 : 7" class="px-5 py-16 text-center">
                                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><x-icon name="notebook-pen" class="h-6 w-6" /></span>
                                        <p class="mt-3 font-semibold text-slate-800">Your notebook is empty</p>
                                        <p class="mt-1 text-sm text-slate-500">Add a wage entry to start your ledger.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500">{{ count($wages) }} recorded {{ \Illuminate\Support\Str::plural('entry', count($wages)) }}</div>
            </section>
        </div>
    </div>
@endsection
