<x-guest-layout maxWidth="max-w-2xl">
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

        <div class="mb-6">
            <div class="mb-2 inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#005BFF]">
                <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                Get started for free
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-[#0B2A5B]">Create account</h1>

            <p class="mt-1.5 text-sm leading-6 text-slate-500">
                Choose your account type and enter your details to join GarmentHub.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" data-recaptcha-action="register" class="space-y-5">
            @csrf
            <input type="hidden" name="recaptcha_token" value="">

            <div>
                <div class="mb-3 flex items-center justify-between">
                    <label class="text-sm font-bold text-[#003FB8]">
                        Choose account type
                        <span class="text-rose-500">*</span>
                    </label>
                    <span class="text-xs text-slate-400">Step 01</span>
                </div>

                <div class="grid grid-cols-3 gap-2 sm:gap-3">
                    <button type="button" @click="accountType = 'business_owner'"
                        :aria-pressed="accountType === 'business_owner'"
                        class="account-type-option rounded-xl border bg-white px-2 py-4 text-center transition-all duration-200 sm:px-3"
                        :class="accountType === 'business_owner'
                            ? 'border-[#005BFF] bg-white shadow-sm ring-1 ring-[#005BFF]'
                            : 'border-slate-200 bg-white hover:border-blue-300 hover:bg-white'">
                        <p class="text-xs font-bold text-[#003FB8] sm:text-sm">Business Owner</p>
                        <p class="mt-1 text-[10px] leading-4 text-slate-500 sm:text-xs">Manage business</p>
                    </button>

                    <button type="button" @click="accountType = 'supplier'"
                        :aria-pressed="accountType === 'supplier'"
                        class="account-type-option rounded-xl border bg-white px-2 py-4 text-center transition-all duration-200 sm:px-3"
                        :class="accountType === 'supplier'
                            ? 'border-[#005BFF] bg-white shadow-sm ring-1 ring-[#005BFF]'
                            : 'border-slate-200 bg-white hover:border-blue-300 hover:bg-white'">
                        <p class="text-xs font-bold text-[#003FB8] sm:text-sm">Supplier</p>
                        <p class="mt-1 text-[10px] leading-4 text-slate-500 sm:text-xs">Supply materials</p>
                    </button>

                    <button type="button" @click="accountType = 'employee'"
                        :aria-pressed="accountType === 'employee'"
                        class="account-type-option rounded-xl border bg-white px-2 py-4 text-center transition-all duration-200 sm:px-3"
                        :class="accountType === 'employee'
                            ? 'border-[#005BFF] bg-white shadow-sm ring-1 ring-[#005BFF]'
                            : 'border-slate-200 bg-white hover:border-blue-300 hover:bg-white'">
                        <p class="text-xs font-bold text-[#003FB8] sm:text-sm">Employee</p>
                        <p class="mt-1 text-[10px] leading-4 text-slate-500 sm:text-xs">Join a business</p>
                    </button>
                </div>

                <input type="hidden" name="account_type" :value="accountType">
                <x-input-error :messages="$errors->get('account_type')" class="mt-2" />
            </div>

            <div x-show="accountType === 'employee'" x-transition x-cloak
                class="space-y-4 rounded-xl border border-slate-200 bg-white p-4">
                <div>
                    <label for="business_owner_id" class="mb-2 block text-sm font-bold text-slate-700">
                        Select Business to Join
                        <span class="text-rose-500">*</span>
                    </label>

                    <select id="business_owner_id" name="business_owner_id" x-model="businessOwnerId"
                        :disabled="accountType !== 'employee'"
                        class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200 disabled:bg-slate-50">
                        <option value="" disabled>Select a business</option>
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

            <div class="border-t border-slate-100 pt-5">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-[#003FB8]">Personal information</h3>
                    <span class="text-xs text-slate-400">Step 02</span>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Full name <span class="text-rose-500">*</span>
                        </label>
                        <x-text-input id="name"
                            class="w-full rounded-lg border-slate-200 focus:border-[#005BFF] focus:ring-[#005BFF]"
                            type="text" name="name" :value="old('name')" autofocus autocomplete="name"
                            placeholder="Enter your full name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Email address <span class="text-rose-500">*</span>
                        </label>
                        <x-text-input id="email"
                            class="w-full rounded-lg border-slate-200 focus:border-[#005BFF] focus:ring-[#005BFF]"
                            type="email" name="email" :value="old('email')" autocomplete="username"
                            placeholder="you@company.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Password <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <x-text-input id="password"
                                class="w-full rounded-lg border-slate-200 pr-12 focus:border-[#005BFF] focus:ring-[#005BFF]"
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
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Confirm password <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <x-text-input id="password_confirmation"
                                class="w-full rounded-lg border-slate-200 pr-12 focus:border-[#005BFF] focus:ring-[#005BFF]"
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

            <div class="rounded-lg bg-slate-50 p-3.5">
                <label for="terms" class="flex cursor-pointer items-start gap-2.5 text-sm leading-6 text-slate-600">
                    <input id="terms" type="checkbox" name="terms" value="1" @checked(old('terms'))
                        class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-[#005BFF] focus:ring-[#005BFF]">
                    <span>
                        I agree to the
                        <span class="font-semibold text-[#005BFF]">Terms and Conditions</span>.
                        <span class="text-rose-500">*</span>
                    </span>
                </label>
                <x-input-error :messages="$errors->get('terms')" class="mt-2" />
            </div>

            <div>
                <x-primary-button
                    class="w-full justify-center !rounded-lg !bg-[#005BFF] !py-3 !text-sm !font-bold !shadow-lg !shadow-blue-950/20 transition hover:!bg-[#004FE0] focus:!ring-[#005BFF]">
                    Create your account
                    <svg class="ml-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </x-primary-button>
                <x-input-error :messages="$errors->get('recaptcha_token')" class="mt-3" />
            </div>
        </form>

        <div class="mt-6 border-t border-slate-100 pt-5 text-center">
            <p class="text-sm text-slate-500">
                Already have an account?
                <a href="{{ route('login') }}" class="ml-1 font-bold text-[#005BFF] transition hover:text-blue-900">Sign in</a>
            </p>
        </div>

        <p class="mt-4 text-center text-[11px] text-slate-400">
            Secure registration &middot; Email verification &middot; GarmentHub
        </p>
    </div>
</x-guest-layout>
