@extends(auth()->check() ? 'layouts.app' : 'layouts.public')

@section('title', ($rfqPage ?? false) ? __('Create Request for Quotation') : __('Supplier Marketplace'))

@section('content')
    <div x-data="supplierMarketplace()" class="min-h-screen bg-slate-50 p-4 sm:p-6 lg:p-8">

        <style>
            [x-cloak] {
                display: none !important;
            }

            .marketplace-scrollbar::-webkit-scrollbar {
                height: 5px;
            }

            .marketplace-scrollbar::-webkit-scrollbar-thumb {
                background: #d8cde3;
                border-radius: 10px;
            }

            .marketplace-card {
                transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
            }

            .marketplace-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 25px rgba(45, 10, 65, .07);
                border-color: #d8b4fe;
            }

            .rfq-location-select {
                box-sizing: border-box !important;
                min-height: 52px !important;
                padding: 12px 18px !important;
                border: 2px solid #e5e7eb !important;
                border-radius: 20px !important;
                background: #fff !important;
                color: #1f2937 !important;
                font-size: 14px !important;
                font-weight: 400 !important;
                line-height: 1.4 !important;
                -webkit-user-select: none;
                user-select: none;
            }

            button.rfq-location-select {
                display: flex !important;
                width: 100% !important;
                min-height: 52px !important;
                align-items: center !important;
                justify-content: space-between !important;
                padding: 12px 18px !important;
                background-color: #fff !important;
                color: #1f2937 !important;
            }

            .rfq-location-select > span {
                display: block;
                flex: 1 1 auto;
                color: inherit !important;
                text-align: left;
            }

            .rfq-location-select > svg {
                flex: 0 0 20px;
                color: #334155 !important;
            }

            .rfq-location-select:focus {
                border-color: #a855f7 !important;
                box-shadow: 0 0 0 5px rgba(168, 85, 247, .14) !important;
            }

            .rfq-location-select:disabled {
                border-color: #e5e7eb !important;
                background: #f8fafc !important;
                color: #94a3b8 !important;
                opacity: 1 !important;
            }

            .rfq-location-select:disabled > svg {
                color: #cbd5e1 !important;
            }

            .rfq-location-menu {
                border: 1px solid #e5e7eb !important;
                border-radius: 20px !important;
                background: #fff !important;
                box-shadow: 0 18px 42px rgba(15, 23, 42, .16) !important;
            }

            .rfq-location-search {
                box-sizing: border-box;
                min-height: 60px;
                padding: 14px 18px !important;
                border: 1px solid #e5e7eb !important;
                border-radius: 14px !important;
                background: #fff !important;
                color: #1f2937 !important;
                font-size: 14px !important;
                font-weight: 400 !important;
            }

            .rfq-location-options {
                max-height: min(60vh, 460px);
                overflow-y: auto;
                background: #fff !important;
            }

            .rfq-dropdown-option {
                box-sizing: border-box;
                min-height: 60px;
                padding: 16px 20px !important;
                border: 0 !important;
                border-radius: 12px !important;
                background: #fff !important;
                color: #1f2937 !important;
                font-size: 14px !important;
                line-height: 1.45 !important;
                font-weight: 400 !important;
                -webkit-user-select: none;
                user-select: none;
            }

            button.rfq-dropdown-option,
            button.rfq-dropdown-option:hover,
            button.rfq-dropdown-option:focus {
                display: block !important;
                width: 100% !important;
                padding: 16px 20px !important;
                background-color: #fff !important;
                color: #1f2937 !important;
                text-align: left !important;
            }

            .rfq-dropdown-option:hover,
            .rfq-dropdown-option:focus {
                background-color: #f8fafc !important;
                color: #0f172a !important;
            }

            button.rfq-dropdown-option:hover,
            button.rfq-dropdown-option:focus {
                background-color: #f8fafc !important;
                color: #0f172a !important;
            }
        </style>

        @unless($rfqPage ?? false)
        <!-- PAGE HEADER -->
        <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Supplier Marketplace
                </h1>
                <p class="mt-2 text-sm text-slate-500">
                    Discover garment material suppliers and explore available products.
                </p>
            </div>

            <button type="button" @click="cartOpen = true"
                class="inline-flex items-center gap-2 rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm font-semibold text-blue-800 shadow-sm transition hover:bg-blue-50">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        d="M3 3h2l2.2 11.2a2 2 0 002 1.6h8.9a2 2 0 002-1.6L22 7H6" />
                    <circle cx="10" cy="20" r="1" />
                    <circle cx="18" cy="20" r="1" />
                </svg>
                RFQ Cart
                <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-bold text-blue-800"
                    x-text="cart.length"></span>
            </button>
        </div>

        <!-- SUMMARY CARDS -->
        <section class="mb-8 grid grid-cols-2 gap-3 xl:grid-cols-4">
            <template x-for="stat in stats" :key="stat.label">
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400" x-text="stat.label"></p>
                    <div class="mt-2 flex items-end justify-between gap-2">
                        <span class="text-2xl font-bold text-slate-900" x-text="stat.value"></span>
                        <span class="text-[10px] text-slate-400" x-text="stat.note"></span>
                    </div>
                </div>
            </template>
        </section>

        <!-- AVAILABLE MATERIALS -->
        <section>
            <!-- FILTERS -->
            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <label class="relative">
                        <span class="sr-only">Search materials, suppliers, or categories</span>
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" stroke-width="1.8"></circle>
                            <path d="m16 16 4 4" stroke-width="1.8" stroke-linecap="round"></path>
                        </svg>
                        <input type="search" x-model.debounce.250ms="search" @input="currentPage = 1"
                            aria-label="Search materials, suppliers, or categories"
                            placeholder="Search materials or suppliers"
                            class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-9 pr-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <select x-model="selectedCategory" @change="currentPage = 1" aria-label="Filter by category"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <template x-for="category in categories" :key="category.name">
                            <option :value="category.name" x-text="category.name"></option>
                        </template>
                    </select>

                    <select x-model="selectedSupplier" @change="currentPage = 1" aria-label="Filter by supplier"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option value="All Suppliers">All Suppliers</option>
                        <template x-for="supplier in suppliers" :key="supplier.id">
                            <option :value="supplier.name" x-text="supplier.name"></option>
                        </template>
                    </select>
                </div>

                <div x-show="hasActiveFilters" class="mt-4 flex justify-end border-t border-slate-100 pt-4">
                    <button type="button" x-show="hasActiveFilters" @click="resetFilters()"
                        class="clear-filters-button bg-white text-xs font-semibold text-blue-700 hover:bg-white hover:underline">
                        Clear filters
                    </button>
                </div>
            </div>

            <!-- MATERIAL CARDS -->
            <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-2 xl:grid-cols-3">
                <template x-for="(material, index) in paginatedMaterials" :key="material.id">
                    <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-lg">
                        <button type="button" @click="viewDetails(material)"
                            class="relative block aspect-[4/3] w-full overflow-hidden bg-blue-50 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
                            :aria-label="'View details for ' + material.name">
                            <template x-if="material.image">
                                <img :src="material.image" :alt="material.name"
                                    class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                            </template>
                            <template x-if="!material.image">
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 text-6xl text-blue-300"
                                    aria-hidden="true" x-text="material.icon"></div>
                            </template>
                            <span class="absolute bottom-3 right-3 flex h-9 w-9 items-center justify-center bg-white font-serif text-sm text-slate-900 shadow-sm"
                                x-text="String((currentPage - 1) * perPage + index + 1).padStart(2, '0')"></span>
                            <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-[11px] font-semibold text-slate-700 shadow-sm"
                                x-text="material.category"></span>
                        </button>

                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-start justify-between gap-3">
                                <button type="button" @click="viewDetails(material)"
                                    class="material-name-button min-w-0 bg-transparent text-left font-serif text-xl font-normal leading-tight text-slate-900 transition hover:bg-transparent hover:text-blue-800"
                                    x-text="material.name"></button>
                                <span x-show="material.verified"
                                    class="mt-1 shrink-0 rounded-full bg-emerald-50 px-2 py-1 text-[10px] font-semibold text-emerald-700">Verified</span>
                            </div>

                            <p class="mt-2 text-sm text-slate-500">Supplier: <span x-text="material.supplier"></span></p>

                            <div class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4">
                                <div class="min-w-0">
                                    <p class="text-xs text-slate-400">Unit price</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-900">
                                        <template x-if="material.price !== null">
                                            <span><span x-text="'MMK ' + Number(material.price).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span><span class="font-normal text-slate-500" x-text="' / ' + material.unit"></span></span>
                                        </template>
                                        <template x-if="material.price === null"><span>Price on request</span></template>
                                    </p>
                                </div>
                                <div class="min-w-0 text-right">
                                    <p class="text-xs text-slate-400">Available stock</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-700" x-text="material.stock"></p>
                                </div>
                            </div>

                            <div class="mt-4 flex min-h-7 flex-wrap gap-1.5" x-show="material.colors.length">
                                <template x-for="color in material.colors" :key="color.id">
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-2 py-1 text-[11px] text-slate-600">
                                        <span class="h-3 w-3 rounded-full border border-slate-300" :style="'background-color: ' + color.code"></span>
                                        <span x-text="color.name"></span>
                                    </span>
                                </template>
                            </div>


                            <div class="mt-auto grid grid-cols-2 gap-2 pt-4">
                                <button type="button" @click="addToCart(material)"
                                    :disabled="cart.some(item => item.id === material.id)"
                                    :class="cart.some(item => item.id === material.id) ?
                                        'bg-emerald-700 cursor-default' :
                                        'bg-blue-800 hover:bg-blue-900'"
                                    class="rounded-xl px-3 py-2.5 text-xs font-semibold text-white transition disabled:opacity-90">
                                    <span x-text="cart.some(item => item.id === material.id) ? 'In RFQ Cart' : '+ Add to RFQ Cart'"></span>
                                </button>
                                <button type="button" @click="viewDetails(material)"
                                    class="material-details-button rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-blue-700 hover:bg-blue-700 hover:text-white">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </article>
                </template>
            </div>

            <!-- EMPTY STATE -->
            <div x-show="filteredMaterials.length === 0"
                class="rounded-xl border border-dashed border-slate-300 bg-white py-14 text-center">
                <div class="text-3xl text-slate-300">—</div>
                <p class="mt-3 text-sm font-semibold text-slate-700">No materials found</p>
                <p class="mt-1 text-xs text-slate-400">Try changing your search or filters.</p>
                <button type="button" @click="resetFilters()"
                    class="mt-4 text-xs font-semibold text-blue-700 hover:underline">
                    Reset filters
                </button>
            </div>

            <!-- PAGINATION -->
            <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-slate-400">
                    Browse listings and contact suppliers through an RFQ to request a quotation.
                </p>

                <div class="flex items-center gap-1">
                    <button type="button" @click="currentPage = Math.max(1, currentPage - 1)"
                        :disabled="currentPage === 1"
                        class="rounded-lg px-3 py-2 text-sm text-blue-700 hover:bg-blue-50 disabled:opacity-30">
                        &lsaquo;
                    </button>

                    <template x-for="page in totalPages" :key="page">
                        <button type="button" @click="currentPage = page"
                            :class="currentPage === page ?
                                'bg-blue-700 text-white' :
                                'text-slate-500 hover:bg-blue-50 hover:text-blue-700'"
                            class="min-w-8 rounded-lg px-2 py-2 text-xs font-semibold" x-text="page"></button>
                    </template>

                    <button type="button" @click="currentPage = Math.min(totalPages, currentPage + 1)"
                        :disabled="currentPage === totalPages"
                        class="rounded-lg px-3 py-2 text-sm text-blue-700 hover:bg-blue-50 disabled:opacity-30">
                        &rsaquo;
                    </button>
                </div>
            </div>
        </section>

        <!-- SUPPLIER PROFILE MODAL -->
        <div x-show="supplierProfileOpen" x-cloak @keydown.escape.window="supplierProfileOpen = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4 backdrop-blur-sm"
            @click.self="supplierProfileOpen = false">

            <div x-show="supplierProfileOpen" x-transition
                class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-2xl">

                <div class="flex items-start justify-between border-b border-slate-100 p-6">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-blue-700">
                            Supplier Marketplace
                        </p>
                        <h2 class="mt-1 text-xl font-bold text-slate-900">
                            Supplier Profile
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Learn more about this supplier and their materials.
                        </p>
                    </div>

                    <button type="button" @click="supplierProfileOpen = false"
                        class="neutral-action flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-xl text-slate-500 transition hover:bg-slate-200"
                        aria-label="Close supplier profile">
                        &times;
                    </button>
                </div>

                <div class="p-6">
                    <div class="flex flex-wrap items-center gap-4">
                        <div
                            class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-full border border-slate-200 bg-slate-50 text-2xl font-bold text-blue-700">
                            <template x-if="selectedSupplierProfile?.image">
                                <img :src="selectedSupplierProfile.image" :alt="selectedSupplierProfile.name"
                                    class="h-full w-full object-cover">
                            </template>
                            <template x-if="!selectedSupplierProfile?.image">
                                <span x-text="selectedSupplierProfile?.initials"></span>
                            </template>
                        </div>

                        <div class="min-w-0">
                            <h3 class="text-xl font-bold text-slate-900" x-text="selectedSupplierProfile?.name"></h3>
                            <p class="mt-1 text-sm text-slate-500">Garment Material Supplier</p>
                        </div>
                    </div>

                    <div class="mt-7 space-y-4">
                        <div class="rounded-xl border border-slate-200 p-5">
                            <h4 class="text-sm font-bold text-slate-900">About Supplier</h4>
                            <p class="mt-2 text-sm leading-6 text-slate-600"
                                x-text="selectedSupplierProfile?.description || 'This supplier has not added a description yet.'">
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-xl border border-slate-200 p-5">
                                <h4 class="text-sm font-bold text-slate-900">Contact Person</h4>
                                <p class="mt-2 text-sm text-slate-600" x-text="selectedSupplierProfile?.contactName || 'Not provided'"></p>
                            </div>

                            <div class="rounded-xl border border-slate-200 p-5">
                                <h4 class="text-sm font-bold text-slate-900">Email Address</h4>
                                <p class="mt-2 break-all text-sm text-slate-600" x-text="selectedSupplierProfile?.email || 'Not provided'"></p>
                            </div>

                            <div class="rounded-xl border border-slate-200 p-5 sm:col-span-2">
                                <h4 class="text-sm font-bold text-slate-900">Phone Number</h4>
                                <p class="mt-2 text-sm text-slate-600" x-text="selectedSupplierProfile?.phone || 'Not provided'"></p>
                            </div>
                        </div>

                        <div class="rounded-xl border border-slate-200 p-5">
                            <h4 class="text-sm font-bold text-slate-900">Material Categories</h4>

                            <div class="mt-3 flex flex-wrap gap-2">
                                <template x-if="selectedSupplierProfile?.categories">
                                    <template x-for="category in selectedSupplierProfile.categories.split(',')"
                                        :key="category">
                                        <span
                                            class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700"
                                            x-text="category.trim()"></span>
                                    </template>
                                </template>

                                <template x-if="!selectedSupplierProfile?.categories">
                                    <p class="text-sm text-slate-400">No material categories available.</p>
                                </template>
                            </div>
                        </div>

                        <div class="rounded-xl border border-slate-200 p-5">
                            <h4 class="text-sm font-bold text-slate-900">Available Stock</h4>
                            <p class="mt-2 text-sm text-slate-600"
                                x-text="selectedSupplierProfile?.stock || 'See individual material listings.'"></p>
                        </div>

                        <div class="rounded-xl bg-blue-50 p-4">
                            <p class="text-sm leading-6 text-blue-800">
                                Explore this supplier's available materials in the marketplace.
                                Review material details and available stock before preparing a Request for
                                Quotation (RFQ).
                            </p>
                        </div>
                    </div>

                    <button type="button" @click="supplierProfileOpen = false"
                        class="mt-6 w-full rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Close Profile
                    </button>
                </div>
            </div>
        </div>

        <!-- MATERIAL DETAILS MODAL -->
        <div x-show="detailsOpen" x-cloak role="dialog" aria-modal="true" aria-labelledby="material-details-title"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4"
            @click.self="detailsOpen = false" @keydown.escape.window="detailsOpen = false">

            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Material Details</p>
                        <h3 id="material-details-title" class="mt-1 text-lg font-bold text-slate-900"
                            x-text="selectedMaterial?.name"></h3>
                    </div>
                    <button type="button" @click="detailsOpen = false"
                        class="neutral-action text-xl text-slate-400 hover:text-slate-700" aria-label="Close material details">&times;</button>
                </div>

                <div class="mt-5 rounded-xl bg-slate-50 p-4">
                    <div class="grid grid-cols-2 gap-5 text-xs">
                        <div>
                            <p class="text-slate-400">Supplier</p>
                            <p class="mt-1 font-semibold text-slate-800" x-text="selectedMaterial?.supplier"></p>
                        </div>
                        <div>
                            <p class="text-slate-400">Category</p>
                            <p class="mt-1 font-semibold text-slate-800" x-text="selectedMaterial?.category"></p>
                        </div>
                        <div>
                            <p class="text-slate-400">Price</p>
                            <p class="mt-1 font-semibold text-blue-800"
                                x-text="selectedMaterial && selectedMaterial.price !== null
                                ? Number(selectedMaterial.price).toLocaleString() + ' MMK / ' + selectedMaterial.unit
                                : 'Price on request'">
                            </p>
                        </div>
                        <div>
                            <p class="text-slate-400">Available Stock</p>
                            <p class="mt-1 font-semibold text-slate-800" x-text="selectedMaterial?.stock"></p>
                        </div>
                        <div>
                            <p class="text-slate-400">Availability</p>
                            <p class="mt-1 font-semibold text-slate-800" x-text="selectedMaterial?.stock"></p>
                        </div>
                        <div>
                            <p class="text-slate-400">Supplier Status</p>
                            <p class="mt-1 font-semibold text-slate-700"
                                x-text="selectedMaterial?.verified ? 'Verified' : 'Not verified'"></p>
                        </div>
                    </div>
                </div>

                <button type="button" @click="addToCart(selectedMaterial); detailsOpen = false"
                    :disabled="!selectedMaterial || cart.some(item => item.id === selectedMaterial.id)"
                    class="mt-5 w-full rounded-xl bg-blue-700 py-3 text-sm font-semibold text-white transition hover:bg-blue-800 disabled:opacity-50">
                    <span
                        x-text="cart.some(item => item.id === selectedMaterial?.id)
                    ? 'Already in RFQ Cart'
                    : 'Add to RFQ Cart'"></span>
                </button>
            </div>
        </div>

        <!-- RFQ CART DRAWER -->
        <div x-show="cartOpen" x-cloak class="fixed inset-0 z-50">
            <div class="absolute inset-0 bg-slate-950/50" @click="cartOpen = false"></div>

            <aside class="absolute right-0 top-0 flex h-full w-full max-w-md flex-col bg-white shadow-xl" role="dialog"
                aria-modal="true" aria-labelledby="rfq-cart-title">

                <div class="flex items-center justify-between border-b border-slate-200 p-5">
                    <div>
                        <h3 id="rfq-cart-title" class="text-lg font-bold text-slate-900">RFQ Cart</h3>
                        <p class="text-xs text-slate-500" x-text="cart.length + ' selected materials'"></p>
                    </div>
                    <button type="button" @click="cartOpen = false" class="neutral-action text-xl text-slate-400 hover:text-slate-700"
                        aria-label="Close RFQ cart">&times;</button>
                </div>

                <!-- GUEST LOGIN PROMPT -->
                <div x-show="authPromptOpen" x-cloak
                    class="fixed inset-0 z-[70] flex items-center justify-center bg-slate-950/60 p-4"
                    @click.self="authPromptOpen = false" @keydown.escape.window="authPromptOpen = false">

                    <section class="w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-xl" role="dialog"
                        aria-modal="true" aria-labelledby="rfq-auth-title">

                        <div
                            class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-blue-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>

                        <h3 id="rfq-auth-title" class="mt-4 text-lg font-bold text-slate-900">
                            Sign in to continue
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Your selected materials are ready. Sign in or create an account to continue with your quotation
                            request.
                        </p>

                        <p x-show="cartStorageError" role="status"
                            class="mt-3 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">
                            Your cart could not be saved for later. Keep this page open while signing in.
                        </p>

                        <div class="mt-5 grid gap-2">
                            <a :href="loginUrl" @click.prevent="continueToAuth(loginUrl)"
                                class="rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-800">
                                Sign in
                            </a>
                            <a :href="registerUrl" @click.prevent="continueToAuth(registerUrl)"
                                class="rounded-xl border border-blue-200 px-4 py-3 text-sm font-semibold text-blue-800 hover:bg-blue-50">
                                Create an account
                            </a>
                        </div>

                        <button type="button" @click="authPromptOpen = false"
                            class="mt-4 text-xs font-medium text-slate-500 hover:text-slate-800">
                            Keep browsing
                        </button>
                    </section>
                </div>

                <div class="flex-1 overflow-y-auto p-5">
                    <p x-show="cartStorageError" role="status"
                        class="mb-3 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">
                        Cart storage is unavailable. Your selections will remain only while this page stays open.
                    </p>

                    <template x-for="item in cart" :key="item.id">
                        <div class="mb-3 flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-slate-900" x-text="item.name"></p>
                                <p class="mt-1 text-xs text-slate-500" x-text="item.supplier"></p>
                                <p class="mt-1 text-xs font-semibold text-blue-800"
                                    x-text="item.price !== null
                                    ? Number(item.price).toLocaleString() + ' MMK / ' + item.unit
                                    : 'Price on request'">
                                </p>
                            </div>
                            <button type="button" @click="removeFromCart(item.id)"
                                class="neutral-action shrink-0 text-xs font-semibold text-red-600 hover:underline">
                                Remove
                            </button>
                        </div>
                    </template>

                    <div x-show="cart.length === 0" class="py-16 text-center">
                        <div class="text-4xl">RFQ</div>
                        <p class="mt-3 text-sm font-semibold text-slate-800">Your RFQ Cart is empty</p>
                        <p class="mt-1 text-xs text-slate-500">Add materials to prepare a quotation request.</p>
                    </div>
                </div>

                <div class="border-t border-slate-200 p-5">
                    <button type="button" :disabled="cart.length === 0" @click="openRfqComposer()"
                        class="w-full rounded-xl bg-blue-700 py-3 text-sm font-semibold text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-40">
                        Continue to RFQ
                    </button>
                    <p class="mt-2 text-center text-[10px] text-slate-400"
                        x-text="isAuthenticated
                        ? 'Continue to prepare your quotation request.'
                        : 'Sign in to continue with an RFQ.'">
                    </p>
                </div>
            </aside>
        </div>

        @endunless

        <!-- RFQ COMPOSER -->
        @if($rfqPage ?? false)
        <main class="mx-auto min-h-[calc(100vh-4rem)] w-full max-w-5xl py-2 sm:py-4">
        @else
        <div x-show="rfqComposerOpen" x-cloak
            class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-950/60 p-3 backdrop-blur-sm sm:p-5"
            @click.self="rfqComposerOpen = false" @keydown.escape.window="rfqComposerOpen = false">
        @endif

            <form @submit.prevent="submitRfq"
                class="flex {{ ($rfqPage ?? false) ? 'min-h-[calc(100vh-6rem)] w-full' : 'max-h-[94vh] w-full max-w-3xl' }} flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">

                <!-- HEADER -->
                <div class="flex shrink-0 items-center justify-between border-b border-slate-200 px-5 py-4 sm:px-6">
                    <div>
                        <h3 class="mt-1 text-xl font-bold tracking-tight text-slate-900">
                            Create Request for Quotation
                        </h3>
                        <p class="mt-1 text-xs text-slate-500">
                            Each supplier receives a separate RFQ with its own delivery and commercial details.
                        </p>
                    </div>

                    @if($rfqPage ?? false)
                        <a href="{{ route('supplier.marketplace.index', ['roleSlug' => request()->route('roleSlug')]) }}"
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xl text-slate-500 transition hover:bg-slate-100"
                            aria-label="Back to supplier marketplace">&times;</a>
                    @else
                        <button type="button" @click="rfqComposerOpen = false"
                            class="neutral-action flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white text-xl text-slate-500 transition hover:bg-white"
                            aria-label="Close RFQ form">&times;</button>
                    @endif
                </div>

                <!-- SCROLLABLE FORM CONTENT -->
                <div class="flex-1 space-y-6 overflow-y-auto p-5 sm:p-6">

                    <section>
                        <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">
                                    Suppliers & Selected Materials
                                </h4>
                                <p class="mt-1 text-xs text-slate-500">
                                    Complete the RFQ details separately for each supplier.
                                </p>
                            </div>

                            <span class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700"
                                x-text="supplierGroups.length + (supplierGroups.length === 1 ? ' supplier' : ' suppliers')">
                            </span>
                        </div>

                        <div class="space-y-6">
                            <template x-for="group in supplierGroups" :key="group.id">
                                <div class="overflow-hidden rounded-xl border border-slate-200">

                                    <!-- SUPPLIER GROUP HEADER -->
                                    <div class="flex items-center justify-between gap-3 bg-slate-50 px-4 py-3">
                                        <div class="flex min-w-0 items-center gap-3">
                                            <div
                                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-700">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-width="1.8" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M15 14v.01M15 17v.01" />
                                                </svg>
                                            </div>

                                            <div class="min-w-0">
                                                <h5 class="truncate text-sm font-bold text-slate-900" x-text="group.name">
                                                </h5>
                                                <p class="mt-0.5 text-xs text-slate-500"
                                                    x-text="group.items.length + (group.items.length === 1 ? ' material' : ' materials')">
                                                </p>
                                            </div>
                                        </div>

                                        <span
                                            class="shrink-0 rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[10px] font-semibold text-slate-500">
                                            Separate RFQ
                                        </span>
                                    </div>

                                    <!-- MATERIALS IN THIS SUPPLIER GROUP -->
                                    <div class="divide-y divide-slate-100">
                                        <template x-for="item in group.items" :key="item.id">
                                            <div class="p-4">
                                                <div class="flex flex-wrap items-start justify-between gap-3">
                                                    <div class="flex min-w-0 items-start gap-3">
                                                        <div
                                                            class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-slate-100 text-blue-700">
                                                            <template x-if="item.image">
                                                                <img :src="item.image" :alt="item.name"
                                                                    class="h-full w-full object-cover">
                                                            </template>
                                                            <template x-if="!item.image">
                                                                <span class="text-xl" x-text="item.icon || '\u25A4'"></span>
                                                            </template>
                                                        </div>

                                                        <div class="min-w-0">
                                                            <p class="text-sm font-semibold text-slate-900"
                                                                x-text="item.name"></p>
                                                            <p class="mt-1 text-xs text-slate-500" x-text="item.category">
                                                            </p>
                                                            <p class="mt-1 text-xs text-slate-400"
                                                                x-text="item.stock ? 'Available stock: ' + item.stock : ''">
                                                            </p>
                                                            <div class="mt-2 flex flex-wrap gap-1.5">
                                                                <template x-if="!item.colors?.length">
                                                                    <span class="text-xs text-slate-400">No colors listed</span>
                                                                </template>
                                                                <template x-for="color in (item.colors || [])" :key="color.id">
                                                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-2 py-1 text-[11px] text-slate-600">
                                                                        <span class="h-3 w-3 rounded-full border border-slate-300" :style="'background-color: ' + color.code"></span>
                                                                        <span x-text="color.name"></span>
                                                                    </span>
                                                                </template>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <button type="button" @click="removeFromCart(item.id)"
                                                        class="neutral-action shrink-0 rounded-lg bg-white px-2 py-1 text-xs font-semibold text-red-600 transition hover:bg-white"
                                                        :aria-label="'Remove ' + item.name">
                                                        Remove
                                                    </button>
                                                </div>

                                                <!-- QUANTITY AND SUPPLIER-DEFINED UNIT -->
                                                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                                    <label class="block text-xs font-semibold text-slate-700">
                                                        Quantity
                                                        <input type="number" min="0.01" step="0.01"
                                                            :max="item.available_quantity ?? null"
                                                            :aria-invalid="item.available_quantity !== null && item.requested_quantity !== '' && Number(item.requested_quantity) > Number(item.available_quantity)"
                                                            :class="item.available_quantity !== null && item.requested_quantity !== '' && Number(item.requested_quantity) > Number(item.available_quantity) ? 'border-red-500 focus:border-red-500 focus:ring-red-100' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-100'"
                                                            x-model="item.requested_quantity" required
                                                            placeholder="Enter quantity"
                                                            class="mt-1.5 w-full rounded-lg border bg-white px-3 py-2.5 text-sm font-medium text-slate-800 outline-none transition placeholder:font-normal placeholder:text-slate-400 focus:ring-2">
                                                        <span x-cloak
                                                            x-show="item.available_quantity !== null && item.requested_quantity !== '' && Number(item.requested_quantity) > Number(item.available_quantity)"
                                                            class="mt-1.5 block text-xs font-semibold text-red-600"
                                                            x-text="'Requested quantity exceeds available stock (' + Number(item.available_quantity).toLocaleString('en-US') + ' ' + item.unit + ').'"></span>
                                                    </label>

                                                    <div class="block text-xs font-semibold text-slate-700">
                                                        Measurement Unit
                                                        <p class="mt-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-medium text-slate-800"
                                                            x-text="item.unit || 'Unit not set on supplier listing'"></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- THIS SUPPLIER'S REQUEST SCHEDULE -->
                                    <div class="border-t border-slate-200 p-4 sm:p-5">
                                        <div class="mb-4">
                                            <h5 class="text-sm font-bold text-slate-900">Request Schedule</h5>
                                            <p class="mt-1 text-xs text-slate-500">
                                                Set the quotation deadline and requested delivery date for
                                                <span class="font-semibold" x-text="group.name"></span>.
                                            </p>
                                        </div>

                                        <div class="grid gap-4 sm:grid-cols-2">
                                            <label class="block text-xs font-semibold text-slate-700">
                                                Quotation Deadline
                                                <input type="date" x-model="getSupplierRfqDetails(group.id).deadline"
                                                    :min="localToday" required
                                                    class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                            </label>

                                            <label class="block text-xs font-semibold text-slate-700">
                                                Requested Delivery Date
                                                <input type="date"
                                                    x-model="getSupplierRfqDetails(group.id).delivery_date"
                                                    :min="getSupplierRfqDetails(group.id).deadline || localToday" required
                                                    class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                            </label>
                                        </div>
                                    </div>

                                    <!-- THIS SUPPLIER'S DELIVERY DETAILS -->
                                    <div class="border-t border-slate-200 p-4 sm:p-5">
                                        <div class="mb-4">
                                            <h5 class="text-base font-normal tracking-tight text-slate-900">Delivery Details</h5>
                                        </div>

                                        <div class="grid gap-x-6 gap-y-7 sm:grid-cols-2">
                                            <template x-for="[key, label] in [['states','State / Region'],['districts','District'],['townships','Township'],['wards','Ward / Village tract']]" :key="key">
                                                <div class="relative text-sm font-normal text-slate-700" @click.outside="open = false" x-data="{ open: false, query: '' }">
                                                    <span class="mb-2 block text-sm font-normal tracking-tight" x-text="label"></span>
                                                    <button type="button" @click="open = !open; query = ''" :disabled="!getSupplierRfqDetails(group.id)[key].length" style="display:flex!important;width:100%!important;min-height:52px!important;align-items:center!important;justify-content:space-between!important;padding:12px 18px!important;border:2px solid #e5e7eb!important;border-radius:16px!important;background:#fff!important;color:#1f2937!important;font-size:14px!important;font-weight:400!important;box-shadow:none!important;user-select:none!important" class="rfq-dropdown-button rfq-location-select !flex !w-full !items-center !justify-between !rounded-2xl !border-2 !border-slate-100 !bg-white !px-4 !py-3 !text-left !text-sm !font-normal !text-slate-800 !shadow-none !select-none outline-none transition hover:!border-purple-300 focus:!border-purple-500 focus:!ring-4 focus:!ring-purple-100 disabled:!cursor-not-allowed disabled:!bg-slate-50 disabled:!text-slate-400">
                                                        <span x-text="(() => { const d=getSupplierRfqDetails(group.id); const id=d[{states:'state_id',districts:'district_id',townships:'township_id',wards:'ward_id'}[key]]; const row=d[key].find(x=>String(x.id)===String(id)); return row ? (row.name_local ? `${row.name} (${row.name_local})` : row.name) : 'Select ' + label; })()"></span>
                                                        <svg class="ml-3 h-5 w-5 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                    </button>
                                                    <div x-cloak x-show="open" x-transition class="rfq-location-menu absolute z-40 mt-3 w-full overflow-hidden rounded-2xl border border-slate-200 !bg-white shadow-2xl ring-1 ring-black/5">
                                                        <div class="sticky top-0 border-b border-slate-100 !bg-white p-3"><input type="search" x-model="query" @keydown.escape.stop="open = false" :placeholder="'Search ' + label.toLowerCase() + '…'" class="rfq-location-search w-full rounded-xl border border-slate-200 !bg-white px-4 py-4 text-sm font-normal text-slate-800 placeholder:text-slate-400 focus:border-purple-400 focus:outline-none focus:ring-2 focus:ring-purple-100"></div>
                                                        <div class="rfq-location-options max-h-80 overflow-y-auto !bg-white p-2">
                                                            <template x-for="option in getSupplierRfqDetails(group.id)[key].filter(item => `${item.name} ${item.name_local || ''}`.toLowerCase().includes(query.toLowerCase()))" :key="option.id"><button type="button" @click="setRfqLocation(group.id, key, option.id); open = false; query = ''" style="display:block!important;width:100%!important;min-height:60px!important;padding:16px 20px!important;border:0!important;border-radius:12px!important;background:#fff!important;color:#1f2937!important;font-size:14px!important;font-weight:400!important;text-align:left!important;box-shadow:none!important;user-select:none!important" class="rfq-dropdown-option !block !w-full !rounded-xl !bg-white !px-5 !py-4 !text-left !text-sm !font-normal !text-slate-800 !shadow-none transition hover:!bg-slate-100 focus:!bg-slate-100 focus:!outline-none" x-text="option.name_local ? `${option.name} (${option.name_local})` : option.name"></button></template>
                                                            <p x-show="!getSupplierRfqDetails(group.id)[key].some(item => `${item.name} ${item.name_local || ''}`.toLowerCase().includes(query.toLowerCase()))" class="px-4 py-3 text-sm font-normal text-slate-500">No matching locations</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                            <label class="block text-xs font-semibold text-slate-700 sm:col-span-2">Street / Address Details
                                                <textarea rows="2" x-model="getSupplierRfqDetails(group.id).address_details" required maxlength="350" placeholder="Building, street, nearby landmark"
                                                    class="mt-1.5 w-full resize-y rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"></textarea>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- THIS SUPPLIER'S COMMERCIAL TERMS -->
                                    <div class="border-t border-slate-200 p-4 sm:p-5">
                                        <div class="mb-4">
                                            <h5 class="text-sm font-bold text-slate-900">Commercial Terms</h5>
                                        </div>

                                        <label class="block text-xs font-semibold text-slate-700">
                                            <select x-model="getSupplierRfqDetails(group.id).payment_preference"
                                                aria-label="Payment Preference" required
                                                class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                                <option value="payment_on_delivery">Payment on Delivery</option>
                                                <option value="full_advance">Full Advance</option>
                                                <option value="partial_advance">50% Advance, 50% on Delivery</option>
                                                <option value="credit">Credit</option>
                                                <option value="custom">Custom</option>
                                            </select>
                                        </label>

                                        <label class="mt-4 block text-xs font-semibold text-slate-700">
                                            Additional Notes
                                            <textarea rows="2" x-model="getSupplierRfqDetails(group.id).notes"
                                                placeholder="Add any additional notes for this supplier"
                                                class="mt-1.5 w-full resize-y rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"></textarea>
                                        </label>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div x-show="cart.length === 0"
                            class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center">
                            <p class="text-sm font-semibold text-slate-700">No materials selected</p>
                            @unless($rfqPage ?? false)
                                <p class="mt-1 text-xs text-slate-500">Close this form and add materials to your RFQ cart.</p>
                            @else
                                <a href="{{ route('supplier.marketplace.index', ['roleSlug' => request()->route('roleSlug')]) }}" class="mt-3 inline-block text-xs font-semibold text-blue-700 hover:underline">Browse materials</a>
                            @endunless
                        </div>
                    </section>
                </div>

                <!-- FOOTER ACTIONS -->
                <div
                    class="flex shrink-0 flex-col-reverse gap-2 border-t border-slate-200 bg-white px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <p class="text-[11px] text-slate-400">
                        Each supplier group will be submitted as a separate RFQ.
                    </p>

                    <div class="flex justify-end gap-2">
                        @if($rfqPage ?? false)
                            <a href="{{ route('supplier.marketplace.index', ['roleSlug' => request()->route('roleSlug')]) }}"
                                class="cancel-button rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">Back to marketplace</a>
                        @else
                            <button type="button" @click="rfqComposerOpen = false"
                                class="cancel-button rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</button>
                        @endif

                        <button type="submit" :disabled="rfqSubmitting || cart.length === 0"
                            class="rounded-lg bg-blue-700 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-60">
                            <span x-text="rfqSubmitting ? 'Submitting...' : 'Submit RFQ'"></span>
                        </button>
                    </div>
                </div>
            </form>
        @if($rfqPage ?? false)
        </main>
        @else
        </div>
        @endif

        <!-- NOTICE -->
        <div x-show="showNotice" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center bg-slate-950/50 p-4"
            @click.self="showNotice = false">

            <div class="w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-xl">
                <div
                    class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-2xl text-blue-700">
                    &#10003;
                </div>

                <h3 class="mt-3 font-bold text-slate-900" x-text="rfqNoticeTitle"></h3>

                <p class="mt-2 text-xs leading-5 text-slate-500" x-text="rfqNoticeMessage"></p>

                @if($rfqPage ?? false)
                    <a x-show="rfqSubmitted" href="{{ route('supplier.marketplace.index', ['roleSlug' => request()->route('roleSlug')]) }}"
                        class="mt-5 inline-block rounded-lg bg-blue-700 px-6 py-2.5 text-xs font-semibold text-white hover:bg-blue-800">Back to marketplace</a>
                    <button x-show="!rfqSubmitted" type="button" @click="showNotice = false"
                        class="mt-5 rounded-lg bg-blue-700 px-6 py-2.5 text-xs font-semibold text-white hover:bg-blue-800">Close</button>
                @else
                    <button type="button" @click="showNotice = false"
                        class="mt-5 rounded-lg bg-blue-700 px-6 py-2.5 text-xs font-semibold text-white hover:bg-blue-800">Close</button>
                @endif
            </div>
        </div>

    </div>

    <script>
        function supplierMarketplace() {
            return {
                search: '',
                selectedCategory: 'All Categories',
                selectedSupplier: 'All Suppliers',
                sortOrder: 'low',
                verifiedOnly: false,
                availableOnly: false,
                detailsOpen: false,
                supplierProfileOpen: false,
                rfqComposerOpen: @js($rfqPage ?? false),
                cartOpen: false,
                authPromptOpen: false,
                showNotice: false,
                rfqSubmitted: false,
                rfqSubmitting: false,
                rfqNoticeTitle: '',
                rfqNoticeMessage: '',
                selectedMaterial: null,
                selectedSupplierProfile: null,
                cartStorageError: false,

                isAuthenticated: @js(auth()->check()),
                loginUrl: @js(route('login')),
                registerUrl: @js(url('/register')),
                rfqSubmitUrl: @js(route('rfqs.store')),
                rfqCreateUrl: @js(route('rfqs.create', ['roleSlug' => request()->route('roleSlug')])),
                marketplaceUrl: @js(route('supplier.marketplace.index', ['roleSlug' => request()->route('roleSlug')])),
                csrfToken: @js(csrf_token()),

                currentPage: 1,
                perPage: 6,
                cart: [],

                // Each supplier has its own RFQ details.
                supplierRfqDetails: {},

                // Local date used by the date inputs.
                get localToday() {
                    const today = new Date();

                    return `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;
                },

                suppliers: @js(
    $suppliers
        ->map(function ($supplier) use ($listings) {
            $supplierListings = $listings->where('supplier_profile_id', $supplier->id);

            $categories = $supplierListings->pluck('material.category.category_name')->filter()->unique()->values();

            $profileMedia = $supplier->user?->media?->first();

            return [
                'id' => $supplier->id,
                'name' => $supplier->supplier_name,
                'initials' => strtoupper(substr($supplier->supplier_name, 0, 2)),
                'image' => $profileMedia?->url ? route('supplier.profile-image', $supplier->user) : null,
                'contactName' => $supplier->user?->name ?? '',
                'email' => $supplier->user?->email ?? '',
                'phone' => $supplier->user?->phone ?? '',
                'location' => 'Location not provided',
                'verified' => false,
                'categories' => $categories->implode(', '),
                'description' => $supplier->description ?? '',
                'stock' => 'See individual material listings',
            ];
        })
        ->values(),
),

                materials: @js(
    $listings
        ->map(function ($listing) {
            $material = $listing->material;
            $supplier = $listing->supplierProfile;

            $unitName = $material?->measurementUnit?->unit_name ?? 'unit';
            $availableQuantity = $listing->minimum_order_quantity;
            $materialMedia = $listing->media->first();

            return [
                'id' => $listing->id,
                'name' => $material?->material_name ?? 'Unnamed Material',
                'category' => $material?->category?->category_name ?? 'Other',
                'colors' => $listing->colors
                    ->map(
                        fn($color) => [
                            'id' => $color->id,
                            'name' => $color->color_name,
                            'code' => $color->color_code,
                        ],
                    )
                    ->values(),
                'supplier' => $supplier?->supplier_name ?? 'Unknown Supplier',
                'supplier_id' => (int) ($supplier?->id ?? 0),
                'price' => $listing->unit_price !== null ? (float) $listing->unit_price : null,
                'unit' => $unitName,
                'available_quantity' => $availableQuantity !== null ? (float) $availableQuantity : null,
                'stock' => $availableQuantity !== null
                    ? rtrim(rtrim(number_format((float) $availableQuantity, 3), '0'), '.') . ' ' . $unitName
                    : 'Contact supplier for availability',
                'image' => $materialMedia?->url ? \Illuminate\Support\Facades\Storage::disk('public')->url($materialMedia->url) : null,
                'verified' => false,
                'available' => true,
                'icon' => '▤',
            ];
        })
        ->values(),
),

                categoryIcons: {
                    Fabrics: '▤',
                    Fabric: '▤',
                    Threads: '⌁',
                    Thread: '⌁',
                    Buttons: '◉',
                    Zippers: '↔',
                    Labels: '▧',
                    Accessories: '✧'
                },

                init() {
                    this.restoreCart();

                    if (@js($rfqPage ?? false)) {
                        this.supplierGroups.forEach(group => this.getSupplierRfqDetails(group.id));
                    }

                    const url = new URL(window.location.href);
                    const requestedMaterialId = Number(url.searchParams.get('add_material'));

                    if (Number.isSafeInteger(requestedMaterialId) && requestedMaterialId > 0) {
                        const material = this.materials.find(item => item.id === requestedMaterialId);

                        if (material) {
                            this.addToCart(material);
                            this.cartOpen = true;
                        }

                        url.searchParams.delete('add_material');
                        window.history.replaceState({}, '', url);
                    }
                },

                get stats() {
                    return [{
                            label: 'Suppliers',
                            value: this.suppliers.length,
                            note: 'Available profiles'
                        },
                        {
                            label: 'Materials',
                            value: this.materials.length,
                            note: 'Current listings'
                        },
                        {
                            label: 'Verified Suppliers',
                            value: this.suppliers.filter(supplier => supplier.verified).length,
                            note: 'In this marketplace'
                        },
                        {
                            label: 'RFQ Selections',
                            value: this.cart.length,
                            note: 'In your cart'
                        }
                    ];
                },

                get hasActiveFilters() {
                    return this.search !== '' ||
                        this.selectedCategory !== 'All Categories' ||
                        this.selectedSupplier !== 'All Suppliers' ||
                        this.sortOrder !== 'low' ||
                        this.verifiedOnly ||
                        this.availableOnly;
                },

                get categories() {
                    const names = [...new Set(this.materials.map(material => material.category))];

                    return [{
                            name: 'All Categories',
                            icon: '▦',
                            count: this.materials.length
                        },
                        ...names.map(name => ({
                            name,
                            icon: this.categoryIcons[name] || '▤',
                            count: this.materials.filter(material => material.category === name).length
                        }))
                    ];
                },

                get filteredMaterials() {
                    let results = this.materials.filter(item => {
                        const term = this.search.toLowerCase();

                        const matchesSearch =
                            item.name.toLowerCase().includes(term) ||
                            item.supplier.toLowerCase().includes(term) ||
                            item.category.toLowerCase().includes(term);

                        const matchesCategory =
                            this.selectedCategory === 'All Categories' ||
                            item.category === this.selectedCategory;

                        const matchesSupplier =
                            this.selectedSupplier === 'All Suppliers' ||
                            item.supplier === this.selectedSupplier;

                        const matchesVerified = !this.verifiedOnly || item.verified;
                        const matchesAvailable = !this.availableOnly || item.available;

                        return matchesSearch &&
                            matchesCategory &&
                            matchesSupplier &&
                            matchesVerified &&
                            matchesAvailable;
                    });

                    if (this.sortOrder === 'low') {
                        results.sort((a, b) => {
                            if (a.price === null) return 1;
                            if (b.price === null) return -1;
                            return a.price - b.price;
                        });
                    } else if (this.sortOrder === 'high') {
                        results.sort((a, b) => {
                            if (a.price === null) return 1;
                            if (b.price === null) return -1;
                            return b.price - a.price;
                        });
                    } else {
                        results.sort((a, b) => a.name.localeCompare(b.name));
                    }

                    return results;
                },

                get supplierGroups() {
                    const groups = new Map();

                    this.cart.forEach(item => {
                        const key = item.supplier_id || `name:${item.supplier}`;

                        if (!groups.has(key)) {
                            groups.set(key, {
                                id: key,
                                name: item.supplier,
                                items: []
                            });
                        }

                        groups.get(key).items.push(item);
                    });

                    return Array.from(groups.values());
                },

                get totalPages() {
                    return Math.max(1, Math.ceil(this.filteredMaterials.length / this.perPage));
                },

                get paginatedMaterials() {
                    const start = (Math.min(this.currentPage, this.totalPages) - 1) * this.perPage;
                    return this.filteredMaterials.slice(start, start + this.perPage);
                },

                // Create or retrieve the saved RFQ details for a supplier.
                getSupplierRfqDetails(groupId) {
                    if (!this.supplierRfqDetails[groupId]) {
                        this.supplierRfqDetails[groupId] = {
                            deadline: '',
                            delivery_date: '',
                            delivery_address: '', address_details: '',
                            states: [], districts: [], townships: [], wards: [],
                            state_id: '', district_id: '', township_id: '', ward_id: '',
                            payment_preference: 'payment_on_delivery',
                            notes: ''
                        };
                        this.loadRfqLocations(groupId, 'states');
                    }

                    return this.supplierRfqDetails[groupId];
                },

                async loadRfqLocations(groupId, level, parentId) {
                    const detail = this.getSupplierRfqDetails(groupId);
                    const config = {
                        states: ['/address-locations/countries/1/states', 'districts'],
                        districts: [`/address-locations/states/${parentId}/districts`, 'townships'],
                        townships: [`/address-locations/districts/${parentId}/townships`, 'wards'],
                        wards: [`/address-locations/townships/${parentId}/wards`, null],
                    };
                    if (level === 'states' && !detail.states.length) {
                        const response = await fetch(config.states[0], { headers: { Accept: 'application/json' } });
                        if (response.ok) detail.states = await response.json();
                    } else if (parentId) {
                        const response = await fetch(config[level][0], { headers: { Accept: 'application/json' } });
                        if (response.ok) detail[level] = await response.json();
                    }
                },
                async setRfqLocation(groupId, level, value) {
                    const detail = this.getSupplierRfqDetails(groupId);
                    const idKey = { states: 'state_id', districts: 'district_id', townships: 'township_id', wards: 'ward_id' }[level];
                    detail[idKey] = value;
                    const chain = { states: ['districts', 'district_id'], districts: ['townships', 'township_id'], townships: ['wards', 'ward_id'] };
                    const downstream = chain[level];
                    if (downstream) {
                        const [child, childId] = downstream;
                        detail[child] = []; detail[childId] = '';
                        if (child === 'districts' && value) await this.loadRfqLocations(groupId, child, value);
                        if (child === 'townships' && value) await this.loadRfqLocations(groupId, child, value);
                        if (child === 'wards' && value) await this.loadRfqLocations(groupId, child, value);
                    }
                },

                restoreCart() {
                    try {
                        const savedCart = sessionStorage.getItem('supplierMarketplaceRfqCart');

                        if (!savedCart) return;

                        const parsedCart = JSON.parse(savedCart);

                        if (!Array.isArray(parsedCart)) {
                            throw new TypeError('Saved RFQ cart is not a list.');
                        }

                        this.cart = parsedCart
                            .filter(item => item && this.materials.some(material => material.id === item.id))
                            .map(item => ({
                                ...this.materials.find(material => material.id === item.id),
                                ...item,
                                requested_quantity: item.requested_quantity ?? '',
                            }));
                    } catch (error) {
                        console.error('Unable to restore the saved RFQ cart.', error);
                        this.cartStorageError = true;
                    }
                },

                persistCart() {
                    try {
                        sessionStorage.setItem(
                            'supplierMarketplaceRfqCart',
                            JSON.stringify(this.cart)
                        );

                        this.cartStorageError = false;
                        return true;
                    } catch (error) {
                        console.error('Unable to save the RFQ cart.', error);
                        this.cartStorageError = true;
                        return false;
                    }
                },

                continueToAuth(url) {
                    if (this.persistCart()) {
                        window.location.href = url;
                    }
                },

                addToCart(material) {
                    if (!material) return;

                    if (!this.cart.some(item => item.id === material.id)) {
                        this.cart.push({
                            ...material,
                            requested_quantity: '',
                        });

                        this.persistCart();
                    }
                },

                viewSupplier(supplier) {
                    this.selectedSupplierProfile = supplier;
                    this.supplierProfileOpen = true;
                },

                openRfqComposer() {
                    if (!this.isAuthenticated) {
                        this.authPromptOpen = true;
                        return;
                    }

                    if (!this.cart.length) {
                        this.cartOpen = true;
                        return;
                    }

                    if (!@js($rfqPage ?? false)) {
                        if (this.persistCart()) window.location.href = this.rfqCreateUrl;
                        return;
                    }

                    this.rfqSubmitted = false;
                    this.rfqNoticeTitle = '';
                    this.rfqNoticeMessage = '';

                    // Keep existing item quantities when the composer is reopened.
                    this.cart = this.cart.map(item => ({
                        ...item,
                        requested_quantity: item.requested_quantity ?? '',
                    }));

                    // Ensure every current supplier has its own details object.
                    this.supplierGroups.forEach(group => {
                        this.getSupplierRfqDetails(group.id);
                    });

                    this.cartOpen = false;
                    this.rfqComposerOpen = true;
                },

                async submitRfq() {
                    if (!this.isAuthenticated) {
                        window.location.href = this.loginUrl;
                        return;
                    }

                    if (this.rfqSubmitting) return;

                    const groups = this.supplierGroups;

                    if (!groups.length) {
                        this.rfqNoticeTitle = 'No materials selected';
                        this.rfqNoticeMessage = 'Add materials to your RFQ cart before submitting.';
                        this.showNotice = true;
                        return;
                    }

                    // Validate every supplier group before sending any request.
                    for (const group of groups) {
                        const details = this.getSupplierRfqDetails(group.id);

                        if (!details.deadline || details.deadline < this.localToday) {
                            this.rfqNoticeTitle = 'Invalid quotation deadline';
                            this.rfqNoticeMessage =
                                `Please enter a quotation deadline today or later for ${group.name}.`;
                            this.showNotice = true;
                            return;
                        }

                        if (!details.delivery_date || details.delivery_date < details.deadline) {
                            this.rfqNoticeTitle = 'Invalid delivery date';
                            this.rfqNoticeMessage =
                                `The requested delivery date for ${group.name} must be on or after its quotation deadline.`;
                            this.showNotice = true;
                            return;
                        }

                        if (!details.state_id || !details.district_id || !details.township_id || !details.ward_id || !details.address_details.trim()) {
                            this.rfqNoticeTitle = 'Delivery address required';
                            this.rfqNoticeMessage =
                                `Please enter a delivery address for ${group.name}.`;
                            this.showNotice = true;
                            return;
                        }

                        const invalidItem = group.items.find(item =>
                            !Number.isFinite(Number(item.requested_quantity)) ||
                            Number(item.requested_quantity) <= 0
                        );

                        if (invalidItem) {
                            this.rfqNoticeTitle = 'Material details incomplete';
                            this.rfqNoticeMessage =
                                `Enter a valid quantity and measurement unit for ${invalidItem.name} (${group.name}).`;
                            this.showNotice = true;
                            return;
                        }

                        const overstockItem = group.items.find(item =>
                            item.available_quantity !== null && item.available_quantity !== undefined &&
                            Number(item.requested_quantity) > Number(item.available_quantity) + 0.0001
                        );

                        if (overstockItem) {
                            this.rfqNoticeTitle = 'Quantity exceeds available stock';
                            this.rfqNoticeMessage = `${overstockItem.name}: requested quantity exceeds available stock (${Number(overstockItem.available_quantity).toLocaleString('en-US')} ${overstockItem.unit}).`;
                            this.showNotice = true;
                            return;
                        }
                    }

                    this.rfqSubmitting = true;

                    let successfulGroups = 0;
                    let lastReference = null;

                    try {
                        // Submit one independent RFQ request per supplier.
                        for (const group of groups) {
                            const details = this.getSupplierRfqDetails(group.id);

                            const payload = {
                                quotation_deadline: details.deadline,
                                required_date: details.delivery_date,
                                state_id: Number(details.state_id),
                                district_id: Number(details.district_id),
                                township_id: Number(details.township_id),
                                ward_id: Number(details.ward_id),
                                address_details: details.address_details.trim(),
                                delivery_address: [
                                    details.address_details.trim(),
                                    ...['states', 'districts', 'townships', 'wards'].map(level => {
                                        const id = details[{states:'state_id',districts:'district_id',townships:'township_id',wards:'ward_id'}[level]];
                                        const row = details[level].find(option => String(option.id) === String(id));
                                        return row?.name_local ? `${row.name} (${row.name_local})` : row?.name;
                                    })
                                ].filter(Boolean).join(', '),
                                payment_preference: details.payment_preference,
                                notes: details.notes.trim() || null,

                                // Only this supplier's selected listings are included.
                                // The backend should determine the supplier from these listing IDs.
                                items: group.items.map(item => ({
                                    listing_id: Number(item.id),
                                    requested_quantity: Number(item.requested_quantity)
                                }))
                            };

                            const response = await fetch(this.rfqSubmitUrl, {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': this.csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: JSON.stringify(payload)
                            });

                            let result = {};

                            try {
                                result = await response.json();
                            } catch (jsonError) {
                                result = {};
                            }

                            if (!response.ok) {
                                const validationMessage = Object.values(result.errors || {}).flat()[0];

                                // Keep already submitted suppliers removed, but preserve
                                // this supplier and all suppliers that have not been submitted.
                                this.rfqNoticeTitle = successfulGroups > 0 ?
                                    'Some RFQs were submitted' :
                                    'RFQ submission failed';

                                this.rfqNoticeMessage = successfulGroups > 0 ?
                                    `${successfulGroups} supplier RFQ(s) were submitted successfully. The request for ${group.name} failed. ${validationMessage || result.message || 'Please review the remaining details and try again.'}` :
                                    `${group.name}: ${validationMessage || result.message || 'The RFQ could not be submitted. Please try again.'}`;

                                this.rfqComposerOpen = false;
                                this.showNotice = true;
                                return;
                            }

                            successfulGroups++;

                            if (result.data?.rfq_number) {
                                lastReference = result.data.rfq_number;
                            }

                            // Remove only this supplier's items after successful submission.
                            const submittedIds = group.items.map(item => item.id);

                            this.cart = this.cart.filter(item => !submittedIds.includes(item.id));

                            // Remove this supplier's saved form details.
                            delete this.supplierRfqDetails[group.id];

                            this.persistCart();
                        }

                        this.rfqComposerOpen = false;
                        this.rfqSubmitted = true;
                        this.rfqNoticeTitle = 'RFQs submitted successfully';

                        this.rfqNoticeMessage = successfulGroups === 1 ?
                            `Your RFQ was submitted successfully.${lastReference ? ' Reference: ' + lastReference : ''}` :
                            `${successfulGroups} separate RFQs were submitted successfully. Each supplier received only their selected materials and their own request details.`;

                        this.showNotice = true;

                    } catch (error) {
                        console.error('Unable to submit the RFQs.', error);

                        this.rfqNoticeTitle = successfulGroups > 0 ?
                            'Some RFQs were submitted' :
                            'RFQ submission failed';

                        this.rfqNoticeMessage = successfulGroups > 0 ?
                            `${successfulGroups} supplier RFQ(s) were submitted successfully. A connection error interrupted the remaining submissions. Your remaining selections are still in the cart.` :
                            'A connection error prevented the RFQ from being submitted. Your selections are still in the cart.';

                        this.showNotice = true;

                    } finally {
                        this.rfqSubmitting = false;
                    }
                },

                removeFromCart(id) {
                    this.cart = this.cart.filter(item => item.id !== id);
                    this.persistCart();
                },

                viewDetails(material) {
                    this.selectedMaterial = material;
                    this.detailsOpen = true;
                },

                resetFilters() {
                    this.search = '';
                    this.selectedCategory = 'All Categories';
                    this.selectedSupplier = 'All Suppliers';
                    this.sortOrder = 'low';
                    this.verifiedOnly = false;
                    this.availableOnly = false;
                    this.currentPage = 1;
                }
            };
        }
    </script>
@endsection
