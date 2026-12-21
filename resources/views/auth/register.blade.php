<x-guest-layout maxWidth="max-w-[410px]">
    <style>[x-cloak]{display:none!important}</style>
    <div x-data="{
        accountType: '{{ old('account_type', 'business_owner') }}',
        businessOwnerId: '{{ old('business_owner_id', '') }}',
        businesses: @js($employeeBusinesses ?? []),
        businessSearch: '',
        showPassword: false,
        showConfirmPassword: false,
        get filteredBusinesses() {
            const term = this.businessSearch.trim().toLowerCase();
            if (term.length > 0 && term.length < 2) return [];
            return this.businesses.filter(business => [
                business.business_name,
                business.business_code,
                business.owner_name,
                business.email,
            ].filter(Boolean).join(' ').toLowerCase().includes(term));
        },
        chooseBusiness(id) {
            this.businessOwnerId = String(id);
        }
    }" class="w-full">

        <div class="mb-3">
            <h1 class="text-[34px] font-normal leading-tight tracking-tight text-slate-900">Create account</h1>
            <p class="mt-1.5 text-sm leading-5 text-slate-500">Join GarmentHub in under a minute.</p>
        </div>

        @if (session('status'))
            <div role="status" class="mb-3 rounded-lg border border-blue-200 bg-blue-50 px-3.5 py-3 text-sm text-blue-800">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}" data-recaptcha-action="register" class="space-y-2">
            @csrf
            <input type="hidden" name="recaptcha_token" value="">

            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">
                    Account type <span class="text-rose-500">*</span>
                </label>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" @click="accountType = 'business_owner'"
                        :aria-pressed="accountType === 'business_owner'"
                        class="account-type-option flex min-h-10 items-center justify-center rounded-xl border px-2 py-2 text-center text-xs font-medium transition"
                        :class="accountType === 'business_owner'
                            ? 'border-[#005BFF] bg-blue-700 text-white shadow-sm'
                            : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'">
                        Business Owner
                    </button>

                    <button type="button" @click="accountType = 'supplier'"
                        :aria-pressed="accountType === 'supplier'"
                        class="account-type-option flex min-h-10 items-center justify-center rounded-xl border px-2 py-2 text-center text-xs font-medium transition"
                        :class="accountType === 'supplier'
                            ? 'border-[#005BFF] bg-blue-700 text-white shadow-sm'
                            : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'">
                        Supplier
                    </button>

                    <button type="button" @click="accountType = 'employee'"
                        :aria-pressed="accountType === 'employee'"
                        class="account-type-option flex min-h-10 items-center justify-center rounded-xl border px-2 py-2 text-center text-xs font-medium transition"
                        :class="accountType === 'employee'
                            ? 'border-[#005BFF] bg-blue-700 text-white shadow-sm'
                            : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'">
                        Employee
                    </button>
                </div>

                <input type="hidden" name="account_type" :value="accountType">
                <x-input-error :messages="$errors->get('account_type')" class="mt-2" />
            </div>

            <div x-show="accountType === 'employee'" x-transition x-cloak
                class="rounded-xl border border-slate-200 bg-white/70 p-3">
                <div>
                    <label for="business_owner_id" class="mb-1.5 block text-xs font-medium text-slate-600">
                        Business owner <span class="text-rose-500">*</span>
                    </label>

                    <select id="business_owner_id" name="business_owner_id" x-model="businessOwnerId"
                        :disabled="accountType !== 'employee'"
                        class="h-11 w-full rounded-[11px] border border-slate-200 bg-white px-3 text-sm text-slate-700 outline-none transition focus:border-[#005BFF] focus:ring-2 focus:ring-[#005BFF]/15 disabled:bg-slate-50">
                        <option value="" disabled>Select a business owner</option>
                        <template x-for="business in businesses" :key="business.id">
                            <option :value="String(business.id)"
                                x-text="`${business.business_name || business.owner_name || 'Business owner account'}${business.business_code ? ' | ' + business.business_code : ''}${business.owner_name ? ' - Owner: ' + business.owner_name : ''}`"></option>
                        </template>
                    </select>


                    @if (empty($employeeBusinesses))
                        <p class="mt-2 text-xs text-amber-700">
                            No business owner accounts are available yet. Please try again later.
                        </p>
                    @endif

                    <x-input-error :messages="$errors->get('business_owner_id')" class="mt-2" />
                </div>

            </div>

            <div class="space-y-2">
                    <div>
                        <label for="name" class="mb-1 block text-xs font-medium text-slate-600">
                            Full name <span class="text-rose-500">*</span>
                        </label>
                        <x-text-input id="name"
                            class="h-11 w-full rounded-[11px] border-slate-200 px-4 py-0 text-sm shadow-none focus:border-[#005BFF] focus:ring-[#005BFF]/15"
                            type="text" name="name" :value="old('name', session('oauth_profile.name'))" autofocus autocomplete="name"
                            placeholder="Your name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <label for="email" class="mb-1 block text-xs font-medium text-slate-600">
                            Email <span class="text-rose-500">*</span>
                        </label>
                        <x-text-input id="email"
                            class="h-11 w-full rounded-[11px] border-slate-200 px-4 py-0 text-sm shadow-none focus:border-[#005BFF] focus:ring-[#005BFF]/15"
                            type="email" name="email" :value="old('email', session('oauth_profile.email'))" autocomplete="username"
                            placeholder="you@company.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-xs font-medium text-slate-600">
                            Password <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <x-text-input id="password"
                                class="h-11 w-full rounded-[11px] border-slate-200 px-4 py-0 pr-12 text-sm shadow-none focus:border-[#005BFF] focus:ring-[#005BFF]/15"
                                x-bind:type="showPassword ? 'text' : 'password'" name="password"
                                autocomplete="new-password" placeholder="At least 8 characters" />
                            <button type="button" @click="showPassword = !showPassword"
                                aria-label="Toggle password visibility"
                                class="icon-button absolute right-3 top-1/2 -translate-y-1/2 bg-white text-slate-400 transition hover:bg-white hover:text-[#005BFF] focus:outline-none focus:ring-0 focus-visible:ring-0">
                                <svg x-show="!showPassword" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg x-show="showPassword" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="m3 3 18 18" />
                                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                                    <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-3.1 3.9" />
                                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1 block text-xs font-medium text-slate-600">
                            Confirm password <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <x-text-input id="password_confirmation"
                                class="h-11 w-full rounded-[11px] border-slate-200 px-4 py-0 pr-12 text-sm shadow-none focus:border-[#005BFF] focus:ring-[#005BFF]/15"
                                x-bind:type="showConfirmPassword ? 'text' : 'password'"
                                name="password_confirmation" autocomplete="new-password"
                                placeholder="Re-enter your password" />
                            <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                                aria-label="Toggle confirm password visibility"
                                class="icon-button absolute right-3 top-1/2 -translate-y-1/2 bg-white text-slate-400 transition hover:bg-white hover:text-[#005BFF] focus:outline-none focus:ring-0 focus-visible:ring-0">
                                <svg x-show="!showConfirmPassword" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg x-show="showConfirmPassword" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="m3 3 18 18" />
                                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                                    <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-3.1 3.9" />
                                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                </div>
            </div>

            <div class="py-2">
                <label for="terms" class="flex cursor-pointer items-start gap-2 text-xs leading-5 text-slate-600">
                    <input id="terms" type="checkbox" name="terms" value="1" @checked(old('terms'))
                        class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-[#005BFF] focus:ring-[#005BFF]">
                    <span>
                        I agree to the
                        <span class="font-semibold text-[#005BFF]">Terms and Privacy Policy</span>.
                        <span class="text-rose-500">*</span>
                    </span>
                </label>
                <x-input-error :messages="$errors->get('terms')" class="mt-2" />
            </div>

            <div>
                <x-primary-button
                    class="h-12 w-full justify-center !rounded-full !bg-[#2864ed] !py-0 !text-[22px] !font-semibold !shadow-none transition hover:!bg-[#1e55d6] focus:!ring-[#005BFF]">
                    Create account
                    <svg class="ml-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </x-primary-button>
                <x-input-error :messages="$errors->get('recaptcha_token')" class="mt-3" />
            </div>
        </form>

        <div class="mt-2 text-center">
            <p class="text-xs text-slate-500">
                Already have an account?
                <a href="{{ route('login') }}" class="ml-1 font-medium text-slate-900 underline underline-offset-2 transition hover:text-[#005BFF]">Login</a>
            </p>
        </div>

        {{-- <p class="mt-4 text-center text-[11px] text-slate-400">
            Secure registration &middot; Email verification &middot; GarmentHub
        </p> --}}
    </div>
</x-guest-layout>
