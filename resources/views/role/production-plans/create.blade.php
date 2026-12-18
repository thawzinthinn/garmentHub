@extends('layouts.app')

@section('title', 'Create Production Plan')

@section('content')
    <div class="min-h-screen space-y-6 bg-slate-50/50 p-4 sm:p-6 lg:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500">
                    <a href="{{ route('role.production-plans.index', ['roleSlug' => request()->route('roleSlug')]) }}" class="hover:text-blue-700">Production Plans</a>
                    <span>/</span><span class="font-medium text-blue-700">Create Plan</span>
                </div>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Create Production Plan</h1>
                <p class="mt-1 text-sm text-slate-500">Set the product, production target, schedule, required materials, and manager assignment.</p>
            </div>
            <a href="{{ route('role.production-plans.index', ['roleSlug' => request()->route('roleSlug')]) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                <x-icon name="arrow-left" class="h-4 w-4" /> Back to Plans
            </a>
        </div>

        <div class="mx-auto max-w-5xl space-y-5">
            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700"><p class="font-semibold">Please correct the following:</p><ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
                <form method="POST" action="{{ route('role.production-plans.store', ['roleSlug' => request()->route('roleSlug')]) }}" x-data="{ configurations: [{size:'', color:'', quantity:'', materials:[]}], rawMaterials: @js($rawMaterials), addMaterial(configuration, event) { const id = event.target.value; if (!id) return; if (!configuration.materials.some(material => String(material.raw_material_id) === String(id))) configuration.materials.push({raw_material_id:id, quantity:''}); event.target.value = ''; } }" class="space-y-5">
                @csrf
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="mb-6 flex items-start gap-3 border-b border-slate-100 pb-5">
                    <span class="rounded-xl bg-blue-50 p-2.5 text-blue-700"><x-icon name="package" class="h-5 w-5" /></span>
                    <div><h2 class="font-bold text-slate-900">Plan Details</h2><p class="mt-1 text-sm text-slate-500">Describe what you plan to produce and when.</p></div>
                    <span class="ml-auto rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">Plan number: Auto assigned</span>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <label class="md:col-span-2"><span class="mb-1.5 block text-sm font-semibold text-slate-700">Product Name <span class="text-rose-500">*</span></span><input name="product_name" value="{{ old('product_name') }}" required maxlength="180" type="text" placeholder="e.g. Cotton T-Shirt" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">@error('product_name')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror</label>
                    <label><span class="mb-1.5 block text-sm font-semibold text-slate-700">Priority</span><select name="priority" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-700 outline-none focus:border-blue-500"><option value="normal" @selected(old('priority', 'normal') === 'normal')>Normal</option><option value="low" @selected(old('priority') === 'low')>Low</option><option value="high" @selected(old('priority') === 'high')>High</option><option value="urgent" @selected(old('priority') === 'urgent')>Urgent</option></select></label>
                    <label><span class="mb-1.5 block text-sm font-semibold text-slate-700">Start date <span class="text-rose-500">*</span></span><input name="start_date" value="{{ old('start_date') }}" required type="date" min="{{ now()->toDateString() }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm text-slate-700 outline-none focus:border-blue-500"></label>
                    <label><span class="mb-1.5 block text-sm font-semibold text-slate-700">Expected completion <span class="text-rose-500">*</span></span><input name="expected_completion_date" value="{{ old('expected_completion_date') }}" required type="date" min="{{ now()->toDateString() }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm text-slate-700 outline-none focus:border-blue-500"></label>
                </div>
                <div class="mt-7 border-t border-slate-100 pt-6">
                    <div class="mb-5 flex items-center justify-between gap-4"><div><h3 class="font-bold text-slate-900">Product configurations</h3><p class="mt-1 text-sm text-slate-500">Set size, color, product quantity, and all raw materials needed for each configuration.</p></div><button type="button" @click="configurations.push({size:'', color:'', quantity:'', materials:[]})" class="inline-flex shrink-0 items-center gap-2 rounded-lg border border-blue-200 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50"><x-icon name="plus" class="h-4 w-4" />Add configuration</button></div>
                    <template x-for="(configuration, configIndex) in configurations" :key="configIndex">
                        <div class="mb-4 rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:p-5">
                            <div class="mb-4 flex items-center justify-between"><h4 class="text-sm font-bold text-slate-800">Configuration <span x-text="configIndex + 1"></span></h4><button type="button" x-show="configurations.length > 1" @click="configurations.splice(configIndex, 1)" class="neutral-action text-xs font-semibold text-rose-600 hover:text-rose-700">Remove</button></div>
                            <div class="grid gap-4 sm:grid-cols-3"><label><span class="mb-1.5 block text-xs font-semibold text-slate-600">Size</span><input :name="`configurations[${configIndex}][size]`" x-model="configuration.size" maxlength="80" placeholder="e.g. M, XL, 32" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm"></label><label><span class="mb-1.5 block text-xs font-semibold text-slate-600">Color</span><input :name="`configurations[${configIndex}][color]`" x-model="configuration.color" maxlength="80" placeholder="e.g. Navy blue" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm"></label><label><span class="mb-1.5 block text-xs font-semibold text-slate-600">Product quantity <span class="text-rose-500">*</span></span><div class="flex"><input :name="`configurations[${configIndex}][quantity]`" x-model="configuration.quantity" type="number" min="1" required placeholder="Units to produce" class="w-full rounded-l-lg border border-slate-200 px-3 py-2.5 text-sm"><span class="rounded-r-lg border border-l-0 border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-500">pcs</span></div></label></div>
                            <div class="mt-5 border-t border-slate-200 pt-4">
                                <label class="block"><span class="mb-1.5 block text-xs font-semibold text-slate-600">Raw materials <span class="text-rose-500">*</span></span><select @change="addMaterial(configuration, $event)" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm"><option value="">Select a raw material to add</option><template x-for="rawMaterial in rawMaterials" :key="rawMaterial.id"><option :value="rawMaterial.id" :disabled="configuration.materials.some(material => String(material.raw_material_id) === String(rawMaterial.id))" x-text="`${rawMaterial.name} — ${Number(rawMaterial.stock).toFixed(3)} ${rawMaterial.unit} available`"></option></template></select><span class="mt-1 block text-xs text-slate-500">Choose materials one at a time from the dropdown. Each selection is added below.</span></label><div class="mt-3 space-y-3"><template x-for="(material, materialIndex) in configuration.materials" :key="material.raw_material_id"><div class="grid gap-3 rounded-xl border border-blue-100 bg-blue-50/40 p-3 sm:grid-cols-[1.5fr_1fr_auto] sm:items-end"><div><p class="text-sm font-semibold text-slate-800" x-text="rawMaterials.find(item => String(item.id) === String(material.raw_material_id))?.name ?? ''"></p><p class="mt-1 text-xs text-slate-500">Available: <span x-text="`${Number(rawMaterials.find(item => String(item.id) === String(material.raw_material_id))?.stock ?? 0).toFixed(3)} ${rawMaterials.find(item => String(item.id) === String(material.raw_material_id))?.unit ?? ''}`"></span></p><input type="hidden" :name="`configurations[${configIndex}][materials][${materialIndex}][raw_material_id]`" :value="material.raw_material_id"><input type="hidden" :name="`configurations[${configIndex}][materials][${materialIndex}][unit]`" :value="rawMaterials.find(item => String(item.id) === String(material.raw_material_id))?.unit ?? ''"></div><label><span class="mb-1.5 block text-xs font-semibold text-slate-600">Total required quantity</span><div class="relative"><input :name="`configurations[${configIndex}][materials][${materialIndex}][quantity]`" x-model.number="material.quantity" type="number" min="0.001" step="0.001" :max="rawMaterials.find(item => String(item.id) === String(material.raw_material_id))?.stock ?? null" required class="w-full rounded-lg border border-slate-200 px-3 py-2.5 pr-20 text-sm" placeholder="Enter quantity"><span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-500" x-text="rawMaterials.find(item => String(item.id) === String(material.raw_material_id))?.unit ?? ''"></span></div><span x-show="material.raw_material_id && Number(material.quantity || 0) > Number(rawMaterials.find(item => String(item.id) === String(material.raw_material_id))?.stock ?? 0)" x-cloak class="mt-1 block text-xs font-semibold text-rose-600">Required quantity exceeds available raw material stock.</span></label><button type="button" @click="configuration.materials.splice(materialIndex, 1)" class="neutral-action rounded-lg p-2.5 text-slate-400 hover:bg-rose-50 hover:text-rose-600" :aria-label="`Remove ${rawMaterials.find(item => String(item.id) === String(material.raw_material_id))?.name ?? 'material'}`"><x-icon name="trash-2" class="h-4 w-4" /></button></div></template></div>
                            </div>
                        </div>
                    </template>
                </div>            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="mb-6 flex items-start gap-3 border-b border-slate-100 pb-5">
                    <span class="rounded-xl bg-blue-50 p-2.5 text-blue-600"><x-icon name="user-round-check" class="h-5 w-5" /></span>
                    <div><h2 class="font-bold text-slate-900">Assign To</h2><p class="mt-1 text-sm text-slate-500">Choose an active Production &amp; Inventory Manager for this plan.</p></div>
                </div>
                <label class="block max-w-xl"><span class="mb-1.5 block text-sm font-semibold text-slate-700">Production &amp; Inventory Manager <span class="text-rose-500">*</span></span><select name="employee_id" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-700 outline-none focus:border-blue-500"><option value="">Select an active manager</option>@foreach ($employees as $employee)<option value="{{ $employee['id'] }}" @selected(old('employee_id') == $employee['id'])>{{ $employee['name'] }} — {{ $employee['email'] }}</option>@endforeach</select><span class="mt-2 block text-xs text-slate-400">Only active managers approved to join your business are listed.</span></label>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="mb-4 flex items-start gap-3"><span class="rounded-xl bg-slate-100 p-2.5 text-slate-600"><x-icon name="notebook-pen" class="h-5 w-5" /></span><div><h2 class="font-bold text-slate-900">Instructions</h2><p class="mt-1 text-sm text-slate-500">Add notes or production instructions for the assigned employee.</p></div></div>
                <textarea name="instructions" rows="4" maxlength="10000" placeholder="Add production specifications, quality requirements, or other instructions..." class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('instructions') }}</textarea>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('role.production-plans.index', ['roleSlug' => request()->route('roleSlug')]) }}" class="cancel-button rounded-xl border border-slate-200 bg-white px-5 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-800"><x-icon name="clipboard-check" class="h-4 w-4" />Create Production Plan</button>
            </div>
            </form>
        </div>
    </div>
@endsection


