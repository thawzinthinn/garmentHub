@extends($roleDashboard ?? false ? 'layouts.app' : 'layouts.public')

@section('title', 'My profile')

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">

        {{-- Page heading --}}
        <div class="mb-7">
            <p class="text-sm font-medium text-indigo-600">Account settings</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">
                My profile
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                View and update your personal information and account settings.
            </p>
        </div>

        {{-- Success messages --}}
        @if (session('status') === 'profile-image-updated')
            <div role="status"
                class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Profile image updated successfully.
            </div>
        @elseif (session('status') === 'profile-image-removed')
            <div role="status"
                class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Profile image removed successfully.
            </div>
        @elseif (session('status') === 'supplier-profile-updated')
            <div role="status"
                class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Supplier information updated successfully.
            </div>
        @endif

        {{-- Profile summary and photo --}}
        <div class="mb-6 surface-card p-5 sm:p-6">
            <div class="flex flex-wrap items-center gap-4">

                @php
                    $profileMedia = $user->profileImage();
                    $imageVersion = $profileMedia ? sha1($profileMedia->url) : null;
                @endphp

                @if ($profileMedia)
                    <img src="{{ route('profile.image', ['user' => $user]) }}?v={{ $imageVersion }}"
                        alt="{{ $user->name }}" class="h-16 w-16 rounded-full object-cover ring-4 ring-slate-100">
                @else
                    <span
                        class="flex h-16 w-16 items-center justify-center rounded-full bg-indigo-50 text-xl font-semibold text-indigo-700">
                        {{ strtoupper(substr($user->name ?: $user->email, 0, 1)) }}
                    </span>
                @endif

                <div class="min-w-0 flex-1">
                    <h2 class="truncate text-base font-semibold text-slate-900">
                        {{ $user->name }}
                    </h2>

                    <p class="truncate text-sm text-slate-500">
                        {{ $user->email }}
                    </p>

                    {{-- Change profile photo --}}
                    <form method="POST"
                        action="{{ $roleDashboard ?? false
                            ? route('role.profile.image.update', ['roleSlug' => $roleSlugs[$activeRole->id]])
                            : route('profile.image.update') }}"
                        enctype="multipart/form-data" class="mt-3 flex flex-wrap items-center gap-2">
                        @csrf

                        <label class="btn-secondary cursor-pointer px-3">
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="sr-only"
                                onchange="this.form.submit()">
                            Change photo
                        </label>

                        @if ($profileMedia)
                            <button type="submit" form="delete-profile-image"
                                class="text-sm font-medium text-rose-600 hover:text-rose-700">
                                Remove
                            </button>
                        @endif
                    </form>

                    {{-- Remove profile photo --}}
                    <form id="delete-profile-image" method="POST"
                        action="{{ $roleDashboard ?? false
                            ? route('role.profile.image.delete', ['roleSlug' => $roleSlugs[$activeRole->id]])
                            : route('profile.image.delete') }}"
                        class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>

                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>

                <span @class([
                    'rounded-full px-2.5 py-1 text-xs font-medium',
                    'bg-emerald-50 text-emerald-700' => $user->hasVerifiedEmail(),
                    'bg-amber-50 text-amber-700' => !$user->hasVerifiedEmail(),
                ])>
                    {{ $user->hasVerifiedEmail() ? 'Verified email' : 'Email not verified' }}
                </span>
            </div>

            {{-- User roles --}}
            @if ($user->roles->isNotEmpty())
                <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                    @foreach ($user->roles as $role)
                        <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                            {{ \Illuminate\Support\Str::headline($role->name) }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>


        {{-- ========================================= --}}
        {{-- ROLE-SPECIFIC PROFILE INFORMATION        --}}
        {{-- ========================================= --}}

        {{-- Supplier --}}
        @if ($isSupplier)
            <section class="surface-card mb-6 p-5 sm:p-6">

                <div class="mb-5">
                    <h2 class="text-base font-semibold text-slate-900">
                        Supplier information
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Manage your registered supplier profile information.
                    </p>
                </div>

                @if ($supplierProfile)
                    <form method="POST"
                        action="{{ route('role.profile.supplier.update', [
                            'roleSlug' => $roleSlugs[$activeRole->id],
                        ]) }}"
                        class="space-y-5">

                        @csrf
                        @method('PATCH')

                        {{-- Supplier Name --}}
                        <div>
                            <label for="supplier_name" class="block text-sm font-medium text-slate-700">
                                Supplier name
                            </label>

                            <input type="text" id="supplier_name" name="supplier_name"
                                value="{{ old('supplier_name', $supplierProfile->supplier_name) }}" required
                                maxlength="180"
                                class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-violet-500 focus:ring-violet-500">

                            @error('supplier_name')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Supplier Code --}}
                        <div>
                            <label for="supplier_code" class="block text-sm font-medium text-slate-700">
                                Supplier code
                            </label>

                            <input type="text" id="supplier_code" value="{{ $supplierProfile->supplier_code }}" readonly
                                class="mt-1 block w-full rounded-lg border-slate-300 bg-slate-100 text-slate-500 shadow-sm">

                            <p class="mt-1 text-xs text-slate-500">
                                This code is generated by the system and cannot be changed.
                            </p>
                        </div>

                        {{-- Supplier Status --}}
                        <div>
                            <label for="supplier_status" class="block text-sm font-medium text-slate-700">
                                Supplier status
                            </label>

                            <input type="text" id="supplier_status"
                                value="{{ $supplierProfile->status_label ?? 'Not specified' }}" readonly
                                class="mt-1 block w-full rounded-lg border-slate-300 bg-slate-100 text-slate-500 shadow-sm">

                            <p class="mt-1 text-xs text-slate-500">
                                Supplier status is managed by the system.
                            </p>
                        </div>

                        {{-- Description --}}
                        <div>
                            <label for="description" class="block text-sm font-medium text-slate-700">
                                Description
                            </label>

                            <textarea id="description" name="description" rows="4"
                                class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-violet-500 focus:ring-violet-500">{{ old('description', $supplierProfile->description) }}</textarea>

                            @error('description')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Save Button --}}
                        <div class="flex justify-end border-t border-slate-100 pt-4">
                            <button type="submit" class="btn-primary">
                                Save supplier information
                            </button>
                        </div>

                    </form>
                @else
                    <p class="text-sm text-amber-700">
                        No supplier profile has been created for this account yet.
                    </p>
                @endif

                @error('supplier_profile')
                    <p class="mt-3 text-sm text-rose-600">{{ $message }}</p>
                @enderror

            </section>
        @endif


        {{-- Business Owner --}}
        @if ($isBusinessOwner)
            <section class="surface-card mb-6 p-5 sm:p-6">

                <div class="mb-5">
                    <h2 class="text-base font-semibold text-slate-900">
                        My businesses
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Business information associated with your owner account.
                    </p>
                </div>

                @forelse ($ownedBusinesses as $business)
                    <div class="rounded-xl border border-slate-200 p-4 {{ !$loop->last ? 'mb-4' : '' }}">

                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="font-semibold text-slate-900">
                                    {{ $business->business_name }}
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Business code: {{ $business->business_code }}
                                </p>
                            </div>

                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">
                                {{ $business->status_label ?? 'Not specified' }}
                            </span>
                        </div>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                    Business email
                                </p>
                                <p class="mt-1 text-sm text-slate-700">
                                    {{ $business->business_email ?: 'Not provided' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                    Business phone
                                </p>
                                <p class="mt-1 text-sm text-slate-700">
                                    {{ $business->business_phone ?: 'Not provided' }}
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                    Description
                                </p>
                                <p class="mt-1 text-sm leading-6 text-slate-700">
                                    {{ $business->description ?: 'No description added.' }}
                                </p>
                            </div>

                        </div>
                    </div>
                @empty
                    <p class="text-sm text-amber-700">
                        You do not have a registered business yet.
                    </p>
                @endforelse

            </section>
        @endif


        {{-- Employee --}}
        @if ($isEmployee)
            <section class="surface-card mb-6 p-5 sm:p-6">

                <div class="mb-5">
                    <h2 class="text-base font-semibold text-slate-900">
                        My business memberships
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Businesses you have joined and your assigned roles.
                    </p>
                </div>

                @forelse ($employeeMemberships as $membership)
                    <div class="rounded-xl border border-slate-200 p-4 {{ !$loop->last ? 'mb-4' : '' }}">

                        <h3 class="font-semibold text-slate-900">
                            {{ $membership->business_name }}
                        </h3>

                        <p class="mt-1 text-xs text-slate-500">
                            Business code: {{ $membership->business_code }}
                        </p>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                    Assigned role
                                </p>
                                <p class="mt-1 text-sm font-medium text-slate-800">
                                    {{ \Illuminate\Support\Str::headline($membership->business_role) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                    Membership status
                                </p>
                                <p class="mt-1 text-sm font-medium text-slate-800">
                                    {{ $membership->status_label ?? 'Not specified' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                    Joined date
                                </p>
                                <p class="mt-1 text-sm text-slate-700">
                                    {{ $membership->joined_at
                                        ? \Illuminate\Support\Carbon::parse($membership->joined_at)->format('d M Y')
                                        : 'Not recorded' }}
                                </p>
                            </div>

                            @if ($membership->left_at)
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                        Left date
                                    </p>
                                    <p class="mt-1 text-sm text-slate-700">
                                        {{ \Illuminate\Support\Carbon::parse($membership->left_at)->format('d M Y') }}
                                    </p>
                                </div>
                            @endif

                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">
                        You are not currently associated with a business.
                    </p>
                @endforelse

            </section>
        @endif


        {{-- Platform Admin --}}
        @if ($isPlatformAdmin)
            <section class="surface-card mb-6 p-5 sm:p-6">

                <h2 class="text-base font-semibold text-slate-900">
                    Platform administrator information
                </h2>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Your account has platform administrator access.
                    Your administrator permissions are managed through the
                    platform's role and permission system.
                </p>

            </section>
        @endif


        {{-- ========================================= --}}
        {{-- PERSONAL ADDRESSES                       --}}
        {{-- ========================================= --}}

        <section class="surface-card mb-6 p-5 sm:p-6" x-data="{ addressFormOpen: {{ old('_address_form') || request()->filled('edit_address') ? 'true' : 'false' }} }">

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">
                        My addresses
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Your saved delivery and contact addresses.
                    </p>
                </div>

                <button type="button" class="btn-primary" @click="addressFormOpen = !addressFormOpen">
                    <span x-text="addressFormOpen ? 'Close form' : 'Add address'"></span>
                </button>
            </div>

            {{-- Saved address list --}}
            <div class="mt-5 space-y-3">

                @forelse ($addresses as $savedAddress)
                    <div class="rounded-lg border border-slate-200 p-4">

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="font-medium text-slate-900">
                                {{ $savedAddress->building_name ?: 'Saved address' }}
                            </p>

                            <div class="flex items-center gap-2">

                                @if ($savedAddress->is_default)
                                    <span
                                        class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
                                        Default
                                    </span>
                                @endif

                                <a href="{{ request()->fullUrlWithQuery(['edit_address' => $savedAddress->getKey()]) }}#address-form"
                                    class="btn-secondary">
                                    Edit
                                </a>

                            </div>
                        </div>

                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            {{ collect([
                                $savedAddress->address_line_1,
                                $savedAddress->address_line_2,
                                $savedAddress->unit_number,
                                $savedAddress->ward?->name,
                                $savedAddress->township?->name,
                                $savedAddress->district?->name,
                                $savedAddress->state?->name,
                                $savedAddress->country?->name,
                                $savedAddress->postal_code,
                            ])->filter()->implode(', ') }}
                        </p>

                        @if ($savedAddress->landmark)
                            <p class="mt-1 text-xs text-slate-500">
                                Landmark: {{ $savedAddress->landmark }}
                            </p>
                        @endif

                    </div>
                @empty
                    <div class="rounded-lg border border-dashed border-slate-300 px-4 py-6 text-center">
                        <p class="text-sm font-medium text-slate-700">
                            No saved addresses yet.
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            Click Add address to create your first address.
                        </p>
                    </div>
                @endforelse

            </div>

            {{-- Address creation and editing form --}}
            <div id="address-form" x-cloak x-show="addressFormOpen" x-transition class="mt-5">

                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-slate-900">
                        {{ $address->exists ? 'Edit your address' : 'Create your address' }}
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Add the street address and select its location.
                    </p>
                </div>

                <form method="POST"
                    action="{{ $address->exists ? route('addresses.update', $address) : route('addresses.store') }}">
                    @csrf

                    @if ($address->exists)
                        @method('PUT')
                    @endif

                    <input type="hidden" name="_address_form" value="1">

                    @include('addresses._form', [
                        'address' => $address,
                        'countries' => $countries,
                        'locationOptions' => $locationOptions,
                    ])

                    <div class="mt-4 flex justify-end gap-3">
                        <a href="{{ request()->url() }}" class="btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn-primary">
                            {{ $address->exists ? 'Update address' : 'Save address' }}
                        </button>
                    </div>
                </form>

            </div>
        </section>


        {{-- ========================================= --}}
        {{-- COMMON PERSONAL INFORMATION              --}}
        {{-- ========================================= --}}

        <div class="space-y-5">

            {{-- Personal information --}}
            <section class="surface-card p-5 sm:p-6">
                @include('profile.partials.update-profile-information-form', [
                    'user' => $user,
                ])
            </section>

            {{-- Two-factor authentication --}}
            <section class="surface-card p-5 sm:p-6">

                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">
                            Two-factor authentication
                        </p>

                        <p class="mt-1 text-sm leading-6 text-slate-500">
                            {{ $user->two_factor_enabled
                                ? 'Two-factor authentication is active on this account.'
                                : 'Add an authenticator app for an extra sign-in step.' }}
                        </p>
                    </div>

                    <a href="{{ route($roleDashboard ?? false ? 'role.twofactor.setup' : 'twofactor.setup') }}"
                        class="btn-secondary">
                        {{ $user->two_factor_enabled ? 'Manage 2FA' : 'Set up 2FA' }}
                    </a>
                </div>

            </section>

            {{-- Password --}}
            <section class="surface-card p-5 sm:p-6">
                @include('profile.partials.update-password-form')
            </section>

            {{-- Delete account --}}
            <section class="surface-card border-rose-200 p-5 sm:p-6">
                @include('profile.partials.delete-user-form')
            </section>

        </div>

    </section>
@endsection
