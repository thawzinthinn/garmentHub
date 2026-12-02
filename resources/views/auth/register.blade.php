<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'GarmentHub') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="font-sans antialiased text-slate-800 bg-white lg:overflow-hidden">
    <div class="min-h-screen flex flex-col lg:h-screen lg:flex-row">

        {{-- FIXED LEFT PANEL (Desktop: locked viewport height, does not scroll) --}}
        <aside
            class="w-full lg:w-5/12 xl:w-[42%] lg:h-screen lg:shrink-0 bg-[#24143f] text-white flex flex-col justify-between p-8 sm:p-10 lg:p-12 select-none">
            <div>
                <div
                    class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1 text-xs font-semibold tracking-wide text-purple-200">
                    GarmentHub
                </div>
            </div>

            <div class="my-10 lg:my-0 space-y-4">
                <h1 class="text-3xl sm:text-4xl font-bold tracking-tight leading-tight text-white">
                    Create Account
                </h1>
                <p class="text-sm sm:text-base text-purple-200/80 max-w-md leading-relaxed">
                    Streamline apparel production, source verified materials, and coordinate your team in one workspace.
                </p>
            </div>

            <div
                class="flex items-center justify-between text-xs font-medium tracking-wider uppercase text-purple-200/70">
                <span>&darr; Scroll to continue &darr;</span>
                <span class="hidden sm:inline text-purple-300/60">GarmentHub</span>
            </div>
        </aside>

        {{-- RIGHT PANEL (Only this panel scrolls vertically on desktop) --}}
        <main class="flex-1 bg-white lg:h-screen lg:overflow-y-auto px-6 py-10 sm:px-10 lg:px-14">
            <div x-data="{
                accountType: '{{ old('account_type', 'business_owner') }}',
                employeePosition: '{{ old('employee_position', '') }}',
                showPassword: false,
                showConfirmPassword: false
            }" class="mx-auto w-full max-w-xl">

                {{-- HEADING --}}
                <div class="mb-6">
                    <div
                        class="mb-2 inline-flex items-center gap-2 rounded-full bg-purple-50 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#56347f]">
                        <span class="h-1.5 w-1.5 rounded-full bg-purple-600"></span>
                        Get started for free
                    </div>

                    <h2 class="text-2xl font-bold tracking-tight text-[#24143f]">
                        Registration form
                    </h2>

                    <p class="mt-1.5 text-sm leading-6 text-slate-500">
                        Choose your account type and enter your details to join GarmentHub.
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" data-recaptcha-action="register"
                    class="space-y-5">
                    @csrf
                    <input type="hidden" name="recaptcha_token" value="">

                    {{-- ACCOUNT TYPE (3-COLUMN HORIZONTAL GRID) --}}
                    <div>
                        <div class="mb-3 flex items-center justify-between">
                            <label class="text-sm font-bold text-[#302044]">
                                Choose account type
                                <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-xs text-slate-400">Step 01</span>
                        </div>

                        <div class="grid grid-cols-3 gap-2 sm:gap-3">
                            {{-- BUSINESS OWNER --}}
                            <button type="button" @click="accountType = 'business_owner'; employeePosition = ''"
                                :aria-pressed="accountType === 'business_owner'"
                                class="rounded-xl border px-2 py-4 text-center transition-all duration-200 sm:px-3"
                                :class="accountType === 'business_owner'
                                    ?
                                    'border-[#56347f] bg-[#f5f0fb] shadow-sm ring-1 ring-[#56347f]' :
                                    'border-slate-200 bg-white hover:border-purple-300 hover:bg-purple-50/40'">
                                <p class="text-xs font-bold text-[#302044] sm:text-sm">
                                    Business Owner
                                </p>
                                <p class="mt-1 text-[10px] leading-4 text-slate-500 sm:text-xs">
                                    Manage business
                                </p>
                            </button>

                            {{-- SUPPLIER --}}
                            <button type="button" @click="accountType = 'supplier'; employeePosition = ''"
                                :aria-pressed="accountType === 'supplier'"
                                class="rounded-xl border px-2 py-4 text-center transition-all duration-200 sm:px-3"
                                :class="accountType === 'supplier'
                                    ?
                                    'border-[#56347f] bg-[#f5f0fb] shadow-sm ring-1 ring-[#56347f]' :
                                    'border-slate-200 bg-white hover:border-purple-300 hover:bg-purple-50/40'">
                                <p class="text-xs font-bold text-[#302044] sm:text-sm">
                                    Supplier
                                </p>
                                <p class="mt-1 text-[10px] leading-4 text-slate-500 sm:text-xs">
                                    Supply materials
                                </p>
                            </button>

                            {{-- EMPLOYEE --}}
                            <button type="button" @click="accountType = 'employee'"
                                :aria-pressed="accountType === 'employee'"
                                class="rounded-xl border px-2 py-4 text-center transition-all duration-200 sm:px-3"
                                :class="accountType === 'employee'
                                    ?
                                    'border-[#56347f] bg-[#f5f0fb] shadow-sm ring-1 ring-[#56347f]' :
                                    'border-slate-200 bg-white hover:border-purple-300 hover:bg-purple-50/40'">
                                <p class="text-xs font-bold text-[#302044] sm:text-sm">
                                    Employee
                                </p>
                                <p class="mt-1 text-[10px] leading-4 text-slate-500 sm:text-xs">
                                    Join a business
                                </p>
                            </button>
                        </div>

                        <input type="hidden" name="account_type" :value="accountType">
                        <x-input-error :messages="$errors->get('account_type')" class="mt-2" />
                    </div>

                    {{-- EMPLOYEE POSITION --}}
                    <div x-show="accountType === 'employee'" x-transition x-cloak
                        class="rounded-xl border border-purple-100 bg-[#f8f5fc] p-4">
                        <label for="employee_position" class="mb-2 block text-sm font-bold text-[#302044]">
                            Your employee position
                            <span class="text-rose-500">*</span>
                        </label>

                        <select id="employee_position" name="employee_position" x-model="employeePosition"
                            :required="accountType === 'employee'" :disabled="accountType !== 'employee'"
                            class="w-full rounded-lg border-slate-200 bg-white text-sm shadow-sm focus:border-[#56347f] focus:ring-[#56347f]">
                            <option value="">Select your position</option>
                            <option value="production_manager">Production Manager</option>
                            <option value="inventory_warehouse_manager">Inventory &amp; Warehouse Manager</option>
                        </select>

                        <p class="mt-2 text-xs leading-5 text-slate-500">
                            You will need approval from the Business Owner before accessing business information.
                        </p>

                        <x-input-error :messages="$errors->get('employee_position')" class="mt-2" />
                    </div>

                    {{-- PERSONAL INFORMATION --}}
                    <div class="border-t border-slate-100 pt-5">
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="text-sm font-bold text-[#302044]">
                                Personal information
                            </h3>
                            <span class="text-xs text-slate-400">Step 02</span>
                        </div>

                        <div class="space-y-4">
                            {{-- NAME --}}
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

                            {{-- EMAIL --}}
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

                            {{-- PASSWORD --}}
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
                                        <svg x-show="!showPassword" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        <svg x-show="showPassword" x-cloak class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="m3 3 18 18" />
                                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                                            <path
                                                d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-3.1 3.9" />
                                            <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6" />
                                        </svg>
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            {{-- CONFIRM PASSWORD --}}
                            <div>
                                <label for="password_confirmation"
                                    class="mb-1.5 block text-sm font-semibold text-slate-700">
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
                                        <svg x-show="!showConfirmPassword" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        <svg x-show="showConfirmPassword" x-cloak class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="m3 3 18 18" />
                                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                                            <path
                                                d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-3.1 3.9" />
                                            <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6" />
                                        </svg>
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    {{-- TERMS --}}
                    <div class="rounded-lg bg-slate-50 p-3.5">
                        <label for="terms"
                            class="flex cursor-pointer items-start gap-2.5 text-sm leading-6 text-slate-600">
                            <input id="terms" type="checkbox" name="terms" value="1"
                                @checked(old('terms'))
                                class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-[#56347f] focus:ring-[#56347f]">
                            <span>
                                I agree to the
                                <span class="font-semibold text-[#56347f]">Terms and Conditions</span>.
                                <span class="text-rose-500">*</span>
                            </span>
                        </label>
                        <x-input-error :messages="$errors->get('terms')" class="mt-2" />
                    </div>

                    {{-- SUBMIT --}}
                    <div>
                        <x-primary-button
                            class="w-full justify-center !rounded-lg !bg-[#2b1748] !py-3 !text-sm !font-bold !shadow-lg !shadow-purple-950/20 transition hover:!bg-[#432365] focus:!ring-[#56347f]">
                            Create your account
                            <svg class="ml-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </x-primary-button>

                        <x-input-error :messages="$errors->get('recaptcha_token')" class="mt-3" />
                    </div>
                </form>

                {{-- LOGIN --}}
                <div class="mt-6 border-t border-slate-100 pt-5 text-center">
                    <p class="text-sm text-slate-500">
                        Already have an account?
                        <a href="{{ route('login') }}"
                            class="ml-1 font-bold text-[#56347f] transition hover:text-purple-900">
                            Sign in
                        </a>
                    </p>
                </div>

                <p class="mt-4 text-center text-[11px] text-slate-400">
                    Secure registration &middot; Email verification &middot; GarmentHub
                </p>
            </div>
        </main>

    </div>
</body>

</html>
