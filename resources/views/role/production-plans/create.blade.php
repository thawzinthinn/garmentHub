@extends('layouts.app')

@section('title', 'Create Production Plan')

@section('content')
    <div class="min-h-screen space-y-6 bg-slate-50/50 p-4 sm:p-6 lg:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500">
                    <a href="{{ route('role.production-plans.index', ['roleSlug' => request()->route('roleSlug')]) }}" class="hover:text-purple-700">Production Plans</a>
                    <span>/</span><span class="font-medium text-purple-700">Create Plan</span>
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
                <form method="POST" action="{{ route('role.production-plans.store', ['roleSlug' => request()->route('roleSlug')]) }}" x-data="{ materials: [], products: @js($products ?? []), productId: @js((string) old('product_id', '')), variantId: @js((string) old('variant_id', '')), selectedProduct() { return this.products.find(product => String(product.id) === String(this.productId)) || null } }" class="space-y-5">
                @csrf
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="mb-6 flex items-start gap-3 border-b border-slate-100 pb-5">
                    <span class="rounded-xl bg-purple-50 p-2.5 text-purple-700"><x-icon name="package" class="h-5 w-5" /></span>
                    <div><h2 class="font-bold text-slate-900">Plan Details</h2><p class="mt-1 text-sm text-slate-500">Describe what you plan to produce and when.</p></div>
                    <span class="ml-auto rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">Plan number: Auto assigned</span>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <label class="md:col-span-2"><span class="mb-1.5 block text-sm font-semibold text-slate-700">Product <span class="text-rose-500">*</span></span><select name="product_id" x-model="productId" @change="variantId = ''" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-700 outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100"><option value="">Select an active product</option><template x-for="product in products" :key="product.id"><option :value="product.id" x-text="`${product.name} (${product.code})`"></option></template></select>@error('product_id')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror<p x-show="products.length === 0" class="mt-1 text-xs text-amber-700">No active products found for your business.</p></label>
                    <label x-show="selectedProduct() && selectedProduct().variants.length" class="md:col-span-2"><span class="mb-1.5 block text-sm font-semibold text-slate-700">Product variant <span class="text-rose-500">*</span></span><select name="variant_id" x-model="variantId" :required="!!(selectedProduct() && selectedProduct().variants.length)" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-700 outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100"><option value="">Select a variant</option><template x-for="variant in (selectedProduct()?.variants || [])" :key="variant.id"><option :value="variant.id" x-text="variant.label"></option></template></select>@error('variant_id')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror</label>
                    <label><span class="mb-1.5 block text-sm font-semibold text-slate-700">Production quantity <span class="text-rose-500">*</span></span><div class="flex"><input name="quantity" value="{{ old('quantity') }}" required min="1" type="number" placeholder="Enter quantity" class="w-full rounded-l-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-purple-500"><span class="rounded-r-xl border border-l-0 border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500">pieces</span></div></label>
                    <label><span class="mb-1.5 block text-sm font-semibold text-slate-700">Priority</span><select name="priority" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-700 outline-none focus:border-purple-500"><option value="normal" @selected(old('priority', 'normal') === 'normal')>Normal</option><option value="low" @selected(old('priority') === 'low')>Low</option><option value="high" @selected(old('priority') === 'high')>High</option><option value="urgent" @selected(old('priority') === 'urgent')>Urgent</option></select></label>
                    <label><span class="mb-1.5 block text-sm font-semibold text-slate-700">Start date <span class="text-rose-500">*</span></span><input name="start_date" value="{{ old('start_date') }}" required type="date" min="{{ now()->toDateString() }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm text-slate-700 outline-none focus:border-purple-500"></label>
                    <label><span class="mb-1.5 block text-sm font-semibold text-slate-700">Expected completion <span class="text-rose-500">*</span></span><input name="expected_completion_date" value="{{ old('expected_completion_date') }}" required type="date" min="{{ now()->toDateString() }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm text-slate-700 outline-none focus:border-purple-500"></label>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="mb-6 flex items-start gap-3 border-b border-slate-100 pb-5">
                    <span class="rounded-xl bg-blue-50 p-2.5 text-blue-600"><x-icon name="user-round-check" class="h-5 w-5" /></span>
                    <div><h2 class="font-bold text-slate-900">Assign To</h2><p class="mt-1 text-sm text-slate-500">Choose an active Production &amp; Inventory Manager for this plan.</p></div>
                </div>
                <label class="block max-w-xl"><span class="mb-1.5 block text-sm font-semibold text-slate-700">Production &amp; Inventory Manager <span class="text-rose-500">*</span></span><select name="employee_id" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-700 outline-none focus:border-purple-500"><option value="">Select an active manager</option>@foreach ($employees as $employee)<option value="{{ $employee['id'] }}" @selected(old('employee_id') == $employee['id'])>{{ $employee['name'] }} — {{ $employee['email'] }}</option>@endforeach</select><span class="mt-2 block text-xs text-slate-400">Only active managers approved to join your business are listed.</span></label>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="mb-6 flex items-start gap-3 border-b border-slate-100 pb-5">
                    <span class="rounded-xl bg-amber-50 p-2.5 text-amber-600"><x-icon name="boxes" class="h-5 w-5" /></span>
                    <div><h2 class="font-bold text-slate-900">Required Materials</h2><p class="mt-1 text-sm text-slate-500">Enter the total material requirements for this production plan.</p></div>
                    <button type="button" @click="materials.push({name:'', quantity:'', unit:''})" class="ml-auto inline-flex items-center gap-2 rounded-lg border border-purple-200 px-3 py-2 text-sm font-semibold text-purple-700 hover:bg-purple-50"><x-icon name="plus" class="h-4 w-4" />Add material</button>
                </div>
                <template x-for="(material, index) in materials" :key="index"><div class="mb-3 grid gap-4 rounded-xl border border-slate-200 bg-slate-50/70 p-4 md:grid-cols-[1.5fr_1fr_1fr_auto] md:items-end">
                    <label><span class="mb-1.5 block text-xs font-semibold text-slate-600">Material</span><input :name="`materials[${index}][name]`" x-model="material.name" maxlength="180" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm" placeholder="Material name"></label>
                    <label><span class="mb-1.5 block text-xs font-semibold text-slate-600">Required Quantity</span><input :name="`materials[${index}][quantity]`" x-model="material.quantity" type="number" min="0.001" step="0.001" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm" placeholder="Total amount needed"></label>
                    <label><span class="mb-1.5 block text-xs font-semibold text-slate-600">Unit</span><input :name="`materials[${index}][unit]`" x-model="material.unit" maxlength="30" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm" placeholder="kg, meter, piece"></label>
                    <button type="button" @click="materials.splice(index, 1)" aria-label="Remove material" class="rounded-lg p-2.5 text-slate-400 hover:bg-rose-50 hover:text-rose-600"><x-icon name="trash-2" class="h-4 w-4" /></button>
                </div></template>
                <p class="mt-3 text-xs text-slate-400">Enter the total amount required for the complete production quantity. No per-product calculation is applied.</p>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="mb-4 flex items-start gap-3"><span class="rounded-xl bg-slate-100 p-2.5 text-slate-600"><x-icon name="notebook-pen" class="h-5 w-5" /></span><div><h2 class="font-bold text-slate-900">Instructions</h2><p class="mt-1 text-sm text-slate-500">Add notes or production instructions for the assigned employee.</p></div></div>
                <textarea name="instructions" rows="4" maxlength="10000" placeholder="Add production specifications, quality requirements, or other instructions..." class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100">{{ old('instructions') }}</textarea>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('role.production-plans.index', ['roleSlug' => request()->route('roleSlug')]) }}" class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-700 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-purple-800"><x-icon name="clipboard-check" class="h-4 w-4" />Create Production Plan</button>
            </div>
            </form>
        </div>
    </div>
@endsection
