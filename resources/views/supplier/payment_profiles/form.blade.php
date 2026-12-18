@php($editing = isset($profile))
<form method="POST" action="{{ $editing ? route('supplier.payment_profiles.update', ['roleSlug' => $roleSlug, 'profile' => $profile->id]) : route('supplier.payment_profiles.store', ['roleSlug' => $roleSlug]) }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <section class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div>
            <h2 class="text-lg font-bold text-slate-900">{{ $editing ? 'Edit Payment Account' : 'New Payment Account' }}</h2>
            <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">
                Add the payment account where you want buyers to send money. Buyers will only see accounts you select when responding to a quotation.
            </p>
        </div>

        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4 text-sm leading-6 text-blue-900">
            Enter the payment name buyers will recognize, the account holder, account number, and an image or QR code for this account.
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <label class="text-sm font-medium text-slate-700">
                Payment name <span class="text-red-500">*</span>
                <input name="payment_name" value="{{ old('payment_name', $profileData['payment_name'] ?? '') }}" required maxlength="100" placeholder="e.g. KBZPay, WavePay, KBZ Bank"
                    class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#005BFF] focus:ring-2 focus:ring-[#005BFF]/20">
                @error('payment_name') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="text-sm font-medium text-slate-700">
                Account holder name <span class="text-red-500">*</span>
                <input name="account_holder_name" value="{{ old('account_holder_name', $profileData['account_holder_name'] ?? '') }}" required maxlength="150" placeholder="Name shown on the account"
                    class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#005BFF] focus:ring-2 focus:ring-[#005BFF]/20">
                @error('account_holder_name') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="text-sm font-medium text-slate-700 sm:col-span-2">
                Account number <span class="text-red-500">*</span>
                <input name="account_number" value="{{ old('account_number', $profileData['account_number'] ?? '') }}" required maxlength="100" placeholder="Account number, phone number, or wallet ID"
                    class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#005BFF] focus:ring-2 focus:ring-[#005BFF]/20">
                @error('account_number') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
            </label>
        </div>

        <div class="rounded-xl border border-slate-200 p-4">
            <label class="block text-sm font-medium text-slate-700">
                Payment image or QR code <span class="text-red-500">*</span>
                <input type="file" name="payment_image" accept="image/png,image/jpeg" {{ (!$editing || empty($profileData['image_url'])) ? 'required' : '' }} class="mt-2 block w-full text-sm text-slate-600">
            </label>
            <p class="mt-2 text-xs text-slate-500">PNG or JPG, up to 5 MB. Upload a new image to replace the saved image.</p>
            @if (!empty($profileData['image_url']))
                <img src="{{ $profileData['image_url'] }}" alt="Saved payment account image" class="mt-4 h-40 w-40 rounded-lg border border-slate-200 bg-white object-contain p-2">
            @endif
            @error('payment_image') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </section>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('supplier.payment_profiles.index', ['roleSlug' => $roleSlug]) }}" class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-center text-sm font-semibold text-slate-700">Cancel</a>
        <button type="submit" class="rounded-xl bg-gradient-to-b from-[#005BFF] to-[#004FE0] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:from-[#004FE0] hover:to-[#003FB8]">{{ $editing ? 'Update Payment Account' : 'Save Payment Account' }}</button>
    </div>
</form>
