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
            <div class="mb-2 inline-flex items-center gap-2 rounded-full bg-purple-50 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#56347f]">
                <span class="h-1.5 w-1.5 rounded-full bg-purple-600"></span>
                Get started for free
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-[#24143f]">Create account</h1>

            <p class="mt-1.5 text-sm leading-6 text-slate-500">
                Choose your account type and enter your details to join GarmentHub.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" data-recaptcha-action="register" class="space-y-5">
            @csrf
            <input type="hidden" name="recaptcha_token" value="">

            <div>
                <div class="mb-3 flex items-center justify-between">
                    <label class="text-sm font-bold text-[#302044]">
                        Choose account type
                        <span class="text-rose-500">*</span>
                    </label>
                    <span class="text-xs text-slate-400">Step 01</span>
                </div>

                <div class="grid grid-cols-3 gap-2 sm:gap-3">
                    <button type="button" @click="accountType = 'business_owner'"
                        :aria-pressed="accountType === 'business_owner'"
                        class="rounded-xl border px-2 py-4 text-center transition-all duration-200 sm:px-3"
                        :class="accountType === 'business_owner'
                            ? 'border-[#56347f] bg-[#f5f0fb] shadow-sm ring-1 ring-[#56347f]'
                            : 'border-slate-200 bg-white hover:border-purple-300 hover:bg-purple-50/40'">
                        <p class="text-xs font-bold text-[#302044] sm:text-sm">Business Owner</p>
                        <p class="mt-1 text-[10px] leading-4 text-slate-500 sm:text-xs">Manage business</p>
                    </button>

                    <button type="button" @click="accountType = 'supplier'"
                        :aria-pressed="accountType === 'supplier'"
                        class="rounded-xl border px-2 py-4 text-center transition-all duration-200 sm:px-3"
                        :class="accountType === 'supplier'
                            ? 'border-[#56347f] bg-[#f5f0fb] shadow-sm ring-1 ring-[#56347f]'
                            : 'border-slate-200 bg-white hover:border-purple-300 hover:bg-purple-50/40'">
                        <p class="text-xs font-bold text-[#302044] sm:text-sm">Supplier</p>
                        <p class="mt-1 text-[10px] leading-4 text-slate-500 sm:text-xs">Supply materials</p>
                    </button>

                    <button type="button" @click="accountType = 'employee'"
                        :aria-pressed="accountType === 'employee'"
                        class="rounded-xl border px-2 py-4 text-center transition-all duration-200 sm:px-3"
                        :class="accountType === 'employee'
                            ? 'border-[#56347f] bg-[#f5f0fb] shadow-sm ring-1 ring-[#56347f]'
                            : 'border-slate-200 bg-white hover:border-purple-300 hover:bg-purple-50/40'">
                        <p class="text-xs font-bold text-[#302044] sm:text-sm">Employee</p>
                        <p class="mt-1 text-[10px] leading-4 text-slate-500 sm:text-xs">Join a business</p>
                    </button>
                </div>

                <input type="hidden" name="account_type" :value="accountType">
                <x-input-error :messages="$errors->get('account_type')" class="mt-2" />
            </div>

            <div x-show="accountType === 'employee'" x-transition x-cloak
                class="space-y-4 rounded-xl border border-purple-100 bg-[#f8f5fc] p-4">
                <div>
                    <label for="business_owner_id" class="mb-2 block text-sm font-bold text-[#302044]">
                        Select Business to Join
                        <span class="text-rose-500">*</span>
                    </label>

                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-[#56347f]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m16 16 4 4"></path>
                        </svg>
                        <input id="business_search" type="search" x-model="businessSearch"
                            :disabled="accountType !== 'employee'"
                            placeholder="Search business name, business code, or owner..."
                            class="w-full rounded-lg border border-[#56347f] bg-white py-3 pl-11 pr-4 text-sm shadow-sm outline-none placeholder:text-slate-400 focus:ring-2 focus:ring-purple-100 disabled:bg-slate-50">
                    </div>
                    <p class="mt-1.5 text-xs text-slate-500">Enter at least 2 characters to search.</p>

                    <input type="hidden" id="business_owner_id" name="business_owner_id" :value="businessOwnerId">

                    <div class="mt-2 max-h-56 space-y-1 overflow-y-auto rounded-lg border border-slate-200 bg-white p-2">
                        <template x-for="business in filteredBusinesses" :key="business.id">
                            <button type="button" @click="chooseBusiness(business.id)"
                                class="flex w-full items-center gap-3 rounded-lg border p-2.5 text-left transition"
                                :class="businessOwnerId === String(business.id)
                                    ? 'border-[#56347f] bg-purple-50 ring-1 ring-[#56347f]'
                                    : 'border-transparent hover:border-purple-200 hover:bg-purple-50/50'">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-purple-100 text-[#56347f]">
                                    <template x-if="business.profile_photo_url">
                                        <img :src="business.profile_photo_url" :alt="business.owner_name + ' profile photo'"
                                            class="h-full w-full object-cover">
                                    </template>
                                    <template x-if="!business.profile_photo_url">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                            <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M15 14v.01M15 17v.01" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </template>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-bold text-[#302044]"
                                        x-text="business.business_name || business.owner_name || 'Business owner account'"></span>
                                    <span class="mt-0.5 block truncate text-xs text-slate-500">
                                        <span x-show="business.business_code" x-text="business.business_code"></span>
                                        <span x-show="business.business_code && business.owner_name"> · </span>
                                        Owner: <span x-text="business.owner_name"></span>
                                    </span>
                                </span>
                                <span x-show="businessOwnerId === String(business.id)"
                                    class="rounded-full bg-purple-100 px-2.5 py-1 text-xs font-semibold text-purple-800">Selected</span>
                                <span x-show="businessOwnerId !== String(business.id)"
                                    class="rounded-lg border border-purple-300 px-3 py-1.5 text-xs font-semibold text-purple-800">Select</span>
                            </button>
                        </template>
                        <p x-show="filteredBusinesses.length === 0" class="px-3 py-5 text-center text-sm text-slate-500">
                            No matching businesses found.
                        </p>
                    </div>
                    <p class="mt-1 text-xs text-slate-500">
                        Showing <span x-text="filteredBusinesses.length"></span> matching businesses.
                    </p>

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
                    <h3 class="text-sm font-bold text-[#302044]">Personal information</h3>
                    <span class="text-xs text-slate-400">Step 02</span>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Full name <span class="text-rose-500">*</span>
                        </label>
                        <x-text-input id="name"
                            class="w-full rounded-lg border-slate-200 focus:border-[#56347f] focus:ring-[#56347f]"
                            type="text" name="name" :value="old('name')" autofocus autocomplete="name"
                            placeholder="Enter your full name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Email address <span class="text-rose-500">*</span>
                        </label>
                        <x-text-input id="email"
                            class="w-full rounded-lg border-slate-200 focus:border-[#56347f] focus:ring-[#56347f]"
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
                                class="w-full rounded-lg border-slate-200 pr-12 focus:border-[#56347f] focus:ring-[#56347f]"
                                x-bind:type="showPassword ? 'text' : 'password'" name="password"
                                autocomplete="new-password" placeholder="At least 8 characters" />
                            <button type="button" @click="showPassword = !showPassword"
                                aria-label="Toggle password visibility"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 transition hover:text-[#56347f]">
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
                                class="w-full rounded-lg border-slate-200 pr-12 focus:border-[#56347f] focus:ring-[#56347f]"
                                x-bind:type="showConfirmPassword ? 'text' : 'password'"
                                name="password_confirmation" autocomplete="new-password"
                                placeholder="Re-enter your password" />
                            <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                                aria-label="Toggle confirm password visibility"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 transition hover:text-[#56347f]">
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
                        class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-[#56347f] focus:ring-[#56347f]">
                    <span>
                        I agree to the
                        <span class="font-semibold text-[#56347f]">Terms and Conditions</span>.
                        <span class="text-rose-500">*</span>
                    </span>
                </label>
                <x-input-error :messages="$errors->get('terms')" class="mt-2" />
            </div>

            <div>
                <x-primary-button
                    class="w-full justify-center !rounded-lg !bg-[#2b1748] !py-3 !text-sm !font-bold !shadow-lg !shadow-purple-950/20 transition hover:!bg-[#432365] focus:!ring-[#56347f]">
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
                <a href="{{ route('login') }}" class="ml-1 font-bold text-[#56347f] transition hover:text-purple-900">Sign in</a>
            </p>
        </div>

        <p class="mt-4 text-center text-[11px] text-slate-400">
            Secure registration &middot; Email verification &middot; GarmentHub
        </p>
    </div>
</x-guest-layout>
