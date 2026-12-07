@extends(auth()->check() ? 'layouts.app' : 'layouts.public')

@section('title', __('Supplier Marketplace'))

@section('content')
<div x-data="supplierMarketplace()" class="min-h-screen bg-slate-50 p-4 sm:p-5 lg:p-6">
    <style>
        .marketplace-scrollbar::-webkit-scrollbar {
            height: 5px;
        }

        .marketplace-scrollbar::-webkit-scrollbar-thumb {
            background: #d8cde3;
            border-radius: 10px;
        }

        .marketplace-card {
            transition: all .2s ease;
        }

        .marketplace-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(45, 10, 65, .08);
        }
    </style>

    <!-- Page heading -->
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-xs text-slate-400">
                Procurement & Suppliers / Supplier Marketplace
            </p>
            <h1 class="text-2xl font-bold tracking-tight text-purple-950">
                Supplier Marketplace
            </h1>
            <p class="mt-1 text-xs text-slate-500">Compare materials and choose suppliers before preparing a request.</p>
        </div>

        <button type="button" @click="cartOpen = true"
            class="inline-flex items-center gap-2 rounded-lg border border-purple-200 bg-white px-4 py-2.5 text-sm font-semibold text-purple-950 shadow-sm transition hover:bg-purple-50 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                    d="M3 3h2l2.2 11.2a2 2 0 002 1.6h8.9a2 2 0 002-1.6L22 7H6" />
                <circle cx="10" cy="20" r="1" />
                <circle cx="18" cy="20" r="1" />
            </svg>
            RFQ Cart
            <span class="ml-1 rounded-full bg-lime-400 px-2 py-0.5 text-xs font-bold text-purple-950"
                x-text="cart.length"></span>
        </button>
    </div>

    <!-- Hero search banner -->
    <section class="mb-5 rounded-xl bg-purple-950 px-5 py-6 text-white sm:px-7">
        <h2 class="text-xl font-bold sm:text-2xl">
            Find Materials & Trusted Suppliers
        </h2>
        <p class="mt-1 text-xs text-purple-200">
            Explore garment materials, compare suppliers and collect quotations for your business.
        </p>

        <div class="mt-5 flex max-w-2xl items-center gap-2 rounded-lg bg-white p-1.5">
            <svg class="ml-2 h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7" stroke-width="2" />
                <path stroke-width="2" stroke-linecap="round" d="m16 16 4 4" />
            </svg>

            <input x-model.debounce.200ms="search" @input="currentPage = 1" @keydown.enter="currentPage = 1"
                type="search" aria-label="Search materials and suppliers"
                placeholder="Search materials or suppliers..."
                class="min-w-0 flex-1 border-0 bg-transparent px-2 py-2 text-xs text-slate-800 outline-none placeholder:text-slate-400 focus:ring-0">

            <button type="button" @click="currentPage = 1"
                class="rounded-md bg-purple-950 px-6 py-2 text-xs font-semibold text-white hover:bg-purple-800">
                Search
            </button>
        </div>
    </section>

    <!-- Summary cards -->
    <section class="mb-6 grid grid-cols-2 gap-3 xl:grid-cols-4">
        <template x-for="stat in stats" :key="stat.label">
            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500" x-text="stat.label"></p>
                <div class="mt-1 flex items-end justify-between gap-2">
                    <span class="text-2xl font-bold text-purple-950" x-text="stat.value"></span>
                    <span class="text-[9px] text-slate-400" x-text="stat.note"></span>
                </div>
            </div>
        </template>
    </section>

    <!-- Public supplier profiles -->
    <section class="mb-6">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-purple-950">Supplier Profiles</h3>
                <p class="mt-1 text-[10px] text-slate-500">Review supplier profiles before signing in.</p>
            </div>
        </div>
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <template x-for="supplier in suppliers" :key="supplier.name">
                <button type="button" @click="viewSupplier(supplier)"
                    :aria-label="'View profile for ' + supplier.name"
                    class="rounded-lg border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-purple-300 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-500">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-100 text-sm font-bold text-purple-900"
                            x-text="supplier.initials"></div>
                        <span x-show="supplier.verified"
                            class="rounded-sm bg-lime-100 px-2 py-0.5 text-[8px] font-bold uppercase text-green-800">
                            Verified
                        </span>
                    </div>
                    <h4 class="mt-3 text-xs font-bold text-purple-950" x-text="supplier.name"></h4>
                    <p class="mt-1 text-[10px] text-slate-500" x-text="supplier.location"></p>
                    <p class="mt-3 text-[10px] font-semibold text-purple-700">View supplier profile →</p>
                </button>
            </template>
        </div>
    </section>

    <!-- Browse categories -->
    <section class="mb-6">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="text-sm font-bold text-purple-950">Browse Categories</h3>
            <button type="button" @click="selectedCategory = 'All Categories'; currentPage = 1"
                class="text-[11px] font-semibold text-purple-900 hover:underline">
                View all categories →
            </button>
        </div>

        <div class="marketplace-scrollbar flex gap-3 overflow-x-auto pb-2">
            <template x-for="category in categories" :key="category.name">
                <button type="button" @click="selectedCategory = category.name; currentPage = 1"
                    :aria-pressed="selectedCategory === category.name"
                    :class="selectedCategory === category.name ?
                        'border-purple-900 bg-white ring-1 ring-purple-900' :
                        'border-slate-200 bg-white hover:border-purple-300'"
                    class="flex min-w-[145px] flex-1 items-center gap-3 rounded-lg border px-3 py-3 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-500">
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-slate-100 text-lg text-purple-900"
                        x-text="category.icon"></span>
                    <span>
                        <span class="block text-xs font-bold text-purple-950" x-text="category.name"></span>
                        <span class="mt-0.5 block text-[9px] text-slate-400" x-text="category.count + ' items'"></span>
                    </span>
                </button>
            </template>
        </div>
    </section>

    <!-- Materials heading -->
    <section>
        <div class="mb-3">
            <h3 class="text-sm font-bold text-purple-950">Available Materials</h3>
            <p class="mt-1 text-[10px] text-slate-500">
                Browse material listings from suppliers and add multiple items to your RFQ Cart.
            </p>
        </div>

        <!-- Filters -->
        <div class="mb-4 flex flex-wrap items-center gap-2">
            <select x-model="selectedCategory" @change="currentPage = 1" aria-label="Filter by category"
                class="min-w-[140px] rounded-md border border-slate-200 bg-white px-3 py-2 text-[11px] text-slate-600 outline-none focus:border-purple-500">
                <template x-for="category in categories" :key="category.name">
                    <option x-text="category.name"></option>
                </template>
            </select>

            <select x-model="selectedSupplier" @change="currentPage = 1" aria-label="Filter by supplier"
                class="min-w-[140px] rounded-md border border-slate-200 bg-white px-3 py-2 text-[11px] text-slate-600 outline-none focus:border-purple-500">
                <option value="All Suppliers">All Suppliers</option>
                <template x-for="supplier in suppliers" :key="supplier.name">
                    <option :value="supplier.name" x-text="supplier.name"></option>
                </template>
            </select>

            <select x-model="sortOrder" @change="currentPage = 1" aria-label="Sort materials"
                class="min-w-[140px] rounded-md border border-slate-200 bg-white px-3 py-2 text-[11px] text-slate-600 outline-none focus:border-purple-500">
                <option value="low">Price: Low to High</option>
                <option value="high">Price: High to Low</option>
                <option value="name">Name: A to Z</option>
            </select>

            <button type="button" @click="filtersOpen = !filtersOpen" :aria-expanded="filtersOpen"
                class="rounded-md border border-slate-200 bg-white px-5 py-2 text-[11px] font-semibold text-purple-950 hover:bg-purple-50">
                <svg class="mr-1 inline h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M7 12h10m-7 6h4" />
                </svg>
                More Filters
            </button>

            <span class="ml-auto text-[10px] text-slate-400"
                x-text="'Showing ' + filteredMaterials.length + ' of ' + materials.length + ' materials'"></span>
            <button type="button" x-show="hasActiveFilters" @click="resetFilters()"
                class="text-[11px] font-semibold text-purple-800 hover:underline">
                Clear all
            </button>
        </div>

        <!-- Additional filters -->
        <div x-show="filtersOpen" x-transition
            class="mb-4 flex flex-wrap items-center gap-4 rounded-lg border border-purple-100 bg-white p-4">
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" x-model="verifiedOnly" @change="currentPage = 1"
                    class="rounded border-slate-300 text-purple-900 focus:ring-purple-500">
                Verified suppliers only
            </label>

            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" x-model="availableOnly" @change="currentPage = 1"
                    class="rounded border-slate-300 text-purple-900 focus:ring-purple-500">
                In-stock materials only
            </label>

            <button @click="resetFilters()" class="text-xs font-semibold text-purple-900 hover:underline">
                Clear filters
            </button>
        </div>

        <!-- Material cards -->
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
            <template x-for="material in paginatedMaterials" :key="material.id">
                <article class="marketplace-card rounded-lg border border-slate-200 bg-white p-3 shadow-sm">
                    <div class="flex gap-3">
                        <!-- Material icon placeholder -->
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md bg-slate-100 text-purple-900">
                            <span class="text-2xl" x-text="material.icon"></span>
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="mb-1 flex flex-wrap items-center gap-1">
                                <span x-show="material.verified"
                                    class="rounded-sm bg-lime-100 px-2 py-0.5 text-[8px] font-bold uppercase text-green-800">
                                    Verified Supplier
                                </span>
                                <span x-show="!material.verified"
                                    class="rounded-sm bg-slate-100 px-2 py-0.5 text-[8px] font-bold uppercase text-slate-500">
                                    Supplier
                                </span>
                            </div>

                            <h4 class="truncate text-xs font-bold text-purple-950" x-text="material.name"></h4>
                            <p class="mt-1 truncate text-[10px] text-slate-500" x-text="material.supplier"></p>
                        </div>
                    </div>

                    <div class="mt-3">
                        <p class="text-base font-bold text-purple-950">
                            <span x-text="Number(material.price).toLocaleString()"></span>
                            <span class="text-[10px] font-medium text-slate-500"
                                x-text="'MMK / ' + material.unit"></span>
                        </p>

                        <p class="mt-1 text-[10px] text-slate-500" x-text="'Minimum order: ' + material.minimum"></p>
                        <p class="mt-0.5 text-[10px] text-slate-500" x-text="'Available stock: ' + material.stock">
                        </p>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2">
                        <button type="button" @click="addToCart(material)"
                            :disabled="cart.some(item => item.id === material.id)"
                            :class="cart.some(item => item.id === material.id) ?
                                'bg-green-700 cursor-default' :
                                'bg-purple-950 hover:bg-purple-800'"
                            class="rounded-md px-2 py-2 text-[9px] font-semibold text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2">
                            <span x-text="cart.some(item => item.id === material.id) ? '✓ In RFQ Cart' : '+ Add to RFQ Cart'"></span>
                        </button>

                        <button type="button" @click="viewDetails(material)"
                            class="rounded-md border border-slate-200 bg-white px-2 py-2 text-[9px] font-semibold text-purple-950 hover:bg-purple-50">
                            View Details
                        </button>
                    </div>
                </article>
            </template>
        </div>

        <!-- Empty state -->
        <div x-show="filteredMaterials.length === 0"
            class="rounded-lg border border-dashed border-slate-300 bg-white py-12 text-center">
            <div class="text-3xl">⌕</div>
            <p class="mt-2 text-sm font-semibold text-purple-950">No materials found</p>
            <p class="mt-1 text-xs text-slate-500">Try changing your search or filters.</p>
            <button @click="resetFilters()" class="mt-3 text-xs font-semibold text-purple-900 hover:underline">
                Reset filters
            </button>
        </div>

        <!-- Pagination -->
        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
            <p class="text-[10px] text-slate-400">
                Marketplace listings shown for browsing. Contact the supplier through an RFQ to request a quotation.
            </p>

            <div class="flex items-center gap-1">
                <button @click="currentPage = Math.max(1, currentPage - 1)" :disabled="currentPage === 1"
                    class="rounded px-2 py-1 text-xs text-purple-900 hover:bg-purple-100 disabled:opacity-30">
                    ‹
                </button>

                <template x-for="page in totalPages" :key="page">
                    <button @click="currentPage = page"
                        :class="currentPage === page ? 'font-bold text-purple-950 underline' :
                            'text-slate-500 hover:text-purple-900'"
                        class="px-1.5 py-1 text-[10px]" x-text="page"></button>
                </template>

                <button @click="currentPage = Math.min(totalPages, currentPage + 1)"
                    :disabled="currentPage === totalPages"
                    class="rounded px-2 py-1 text-xs text-purple-900 hover:bg-purple-100 disabled:opacity-30">
                    ›
                </button>
            </div>
        </div>
    </section>

    <!-- Public supplier profile modal -->
    <div x-show="supplierProfileOpen" x-cloak role="dialog" aria-modal="true"
        aria-labelledby="supplier-profile-title"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4"
        @click.self="supplierProfileOpen = false" @keydown.escape.window="supplierProfileOpen = false">
        <div class="w-full max-w-lg rounded-xl bg-white p-5 shadow-xl">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-purple-100 text-sm font-bold text-purple-900"
                        x-text="selectedSupplierProfile?.initials"></div>
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-purple-700">Supplier Profile</p>
                        <h3 id="supplier-profile-title" class="mt-1 text-lg font-bold text-purple-950"
                            x-text="selectedSupplierProfile?.name"></h3>
                    </div>
                </div>
                <button type="button" @click="supplierProfileOpen = false"
                    class="text-xl text-slate-400 hover:text-slate-700" aria-label="Close">×</button>
            </div>
            <div class="mt-5 space-y-4 rounded-lg border border-slate-200 p-4">
                <div>
                    <p class="text-[10px] uppercase tracking-wide text-slate-400">Location</p>
                    <p class="mt-1 text-xs font-semibold text-slate-800" x-text="selectedSupplierProfile?.location"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-wide text-slate-400">Categories</p>
                    <p class="mt-1 text-xs text-slate-700" x-text="selectedSupplierProfile?.categories"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-wide text-slate-400">About</p>
                    <p class="mt-1 text-xs leading-5 text-slate-700" x-text="selectedSupplierProfile?.description"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-wide text-slate-400">Minimum Order</p>
                    <p class="mt-1 text-xs font-semibold text-slate-800" x-text="selectedSupplierProfile?.minimum"></p>
                </div>
            </div>
            <p class="mt-4 rounded-lg bg-violet-50 px-4 py-3 text-xs text-violet-800">
                Supplier profiles are available publicly. Sign in to add materials and create an RFQ.
            </p>
        </div>
    </div>

    <!-- Material details modal -->
    <div x-show="detailsOpen" x-cloak role="dialog" aria-modal="true"
        aria-labelledby="material-details-title"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4"
        @click.self="detailsOpen = false" @keydown.escape.window="detailsOpen = false">
        <div class="w-full max-w-md rounded-xl bg-white p-5 shadow-xl">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-purple-700">
                        Material Details
                    </p>
                    <h3 id="material-details-title" class="mt-1 text-lg font-bold text-purple-950"
                        x-text="selectedMaterial?.name"></h3>
                </div>
                <button type="button" @click="detailsOpen = false" class="text-xl text-slate-400 hover:text-slate-700"
                    aria-label="Close material details">×</button>
            </div>

            <div class="mt-4 rounded-lg bg-slate-50 p-4">
                <div class="grid grid-cols-2 gap-4 text-xs">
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
                        <p class="mt-1 font-semibold text-purple-950"
                            x-text="selectedMaterial ? Number(selectedMaterial.price).toLocaleString() + ' MMK / ' + selectedMaterial.unit : ''">
                        </p>
                    </div>
                    <div>
                        <p class="text-slate-400">Minimum order</p>
                        <p class="mt-1 font-semibold text-slate-800" x-text="selectedMaterial?.minimum"></p>
                    </div>
                    <div>
                        <p class="text-slate-400">Available stock</p>
                        <p class="mt-1 font-semibold text-slate-800" x-text="selectedMaterial?.stock"></p>
                    </div>
                    <div>
                        <p class="text-slate-400">Supplier status</p>
                        <p class="mt-1 font-semibold text-green-700"
                            x-text="selectedMaterial?.verified ? 'Verified' : 'Not verified'"></p>
                    </div>
                </div>
            </div>

            <button type="button" @click="addToCart(selectedMaterial); detailsOpen = false"
                :disabled="!selectedMaterial || cart.some(item => item.id === selectedMaterial.id)"
                class="mt-4 w-full rounded-lg bg-purple-950 py-2.5 text-xs font-semibold text-white hover:bg-purple-800 disabled:opacity-50">
                <span x-text="cart.some(item => item.id === selectedMaterial?.id) ? 'Already in RFQ Cart' : 'Add to RFQ Cart'"></span>
            </button>
        </div>
    </div>

    <!-- RFQ cart drawer -->
    <div x-show="cartOpen" x-cloak class="fixed inset-0 z-50">
        <div class="absolute inset-0 bg-slate-950/50" @click="cartOpen = false"></div>

        <aside class="absolute right-0 top-0 flex h-full w-full max-w-md flex-col bg-white shadow-xl"
            role="dialog" aria-modal="true" aria-labelledby="rfq-cart-title">
            <div class="flex items-center justify-between border-b border-slate-200 p-5">
                <div>
                    <h3 id="rfq-cart-title" class="text-lg font-bold text-purple-950">RFQ Cart</h3>
                    <p class="text-xs text-slate-500" x-text="cart.length + ' selected materials'"></p>
                </div>
                <button type="button" @click="cartOpen = false"
                    class="text-xl text-slate-400 hover:text-slate-700" aria-label="Close RFQ cart">×</button>
            </div>

            <!-- Login prompt shown only when a guest starts the RFQ process -->
            <div x-show="authPromptOpen" x-cloak
                class="fixed inset-0 z-[70] flex items-center justify-center bg-slate-950/60 p-4"
                @click.self="authPromptOpen = false" @keydown.escape.window="authPromptOpen = false">
                <section class="w-full max-w-sm rounded-xl bg-white p-6 text-center shadow-xl" role="dialog" aria-modal="true"
                    aria-labelledby="rfq-auth-title">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-purple-100 text-purple-900">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 id="rfq-auth-title" class="mt-4 text-lg font-bold text-purple-950">Sign in to send your RFQ</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Your selected materials are ready. Sign in or create an account to submit a request to the supplier.
                    </p>
                    <p x-show="cartStorageError" role="status" class="mt-3 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">
                        Your cart could not be saved for later. Keep this page open while signing in.
                    </p>
                    <div class="mt-5 grid gap-2">
                        <a :href="loginUrl" @click.prevent="continueToAuth(loginUrl)"
                            class="rounded-lg bg-purple-950 px-4 py-3 text-sm font-semibold text-white hover:bg-purple-800">
                            Sign in
                        </a>
                        <a :href="registerUrl" @click.prevent="continueToAuth(registerUrl)"
                            class="rounded-lg border border-purple-200 px-4 py-3 text-sm font-semibold text-purple-950 hover:bg-purple-50">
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
                    <div class="mb-3 flex items-center justify-between gap-3 rounded-lg border border-slate-200 p-3">
                        <div class="min-w-0">
                            <p class="truncate text-xs font-bold text-purple-950" x-text="item.name"></p>
                            <p class="mt-1 text-[10px] text-slate-500" x-text="item.supplier"></p>
                            <p class="mt-1 text-xs font-semibold text-purple-900"
                                x-text="Number(item.price).toLocaleString() + ' MMK / ' + item.unit"></p>
                        </div>
                        <button @click="removeFromCart(item.id)"
                            class="shrink-0 text-xs font-semibold text-red-600 hover:underline">
                            Remove
                        </button>
                    </div>
                </template>

                <div x-show="cart.length === 0" class="py-16 text-center">
                    <div class="text-4xl">🛒</div>
                    <p class="mt-3 text-sm font-semibold text-purple-950">Your RFQ Cart is empty</p>
                    <p class="mt-1 text-xs text-slate-500">Add materials to prepare a quotation request.</p>
                </div>
            </div>

            <div class="border-t border-slate-200 p-5">
                <button :disabled="cart.length === 0" @click="openRfqComposer()"
                    class="w-full rounded-lg bg-purple-950 py-3 text-xs font-semibold text-white hover:bg-purple-800 disabled:cursor-not-allowed disabled:opacity-40">
                    Continue to RFQ
                </button>
                <p class="mt-2 text-center text-[10px] text-slate-400"
                    x-text="isAuthenticated ? 'Create and send an RFQ after reviewing the selected materials.' : 'Sign in to create and send an RFQ.'"></p>
            </div>
        </aside>
    </div>

    <!-- RFQ composer: available only after authentication -->
    <div x-show="rfqComposerOpen" x-cloak
        class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-950/50 p-4"
        @click.self="rfqComposerOpen = false" @keydown.escape.window="rfqComposerOpen = false">
        <form @submit.prevent="submitRfq"
            class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-xl bg-white shadow-xl">
            <div class="sticky top-0 flex items-center justify-between border-b border-slate-200 bg-white px-5 py-4">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-purple-700">New request</p>
                    <h3 class="mt-1 text-lg font-bold text-purple-950">Create and Send RFQ</h3>
                </div>
                <button type="button" @click="rfqComposerOpen = false"
                    class="text-xl text-slate-400 hover:text-slate-700" aria-label="Close">×</button>
            </div>
            <div class="space-y-4 p-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="text-xs font-semibold text-slate-700">Supplier
                        <input type="text" x-model="rfqForm.supplier" readonly
                            class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-700">
                    </label>
                    <label class="text-xs font-semibold text-slate-700">Material / Item
                        <input type="text" x-model="rfqForm.item" required
                            class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-xs outline-none focus:border-purple-500">
                    </label>
                    <label class="text-xs font-semibold text-slate-700">Quantity
                        <input type="number" min="1" step="1" x-model="rfqForm.quantity" required
                            class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-xs outline-none focus:border-purple-500">
                    </label>
                    <label class="text-xs font-semibold text-slate-700">Unit
                        <select x-model="rfqForm.unit"
                            class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-xs outline-none focus:border-purple-500">
                            <option>yards</option><option>meters</option><option>pieces</option><option>rolls</option><option>kg</option><option>cones</option>
                        </select>
                    </label>
                    <label class="text-xs font-semibold text-slate-700">Quotation Deadline
                        <input type="date" x-model="rfqForm.deadline" required
                            class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-xs outline-none focus:border-purple-500">
                    </label>
                    <label class="text-xs font-semibold text-slate-700">Requested Delivery Date
                        <input type="date" x-model="rfqForm.delivery_date" required
                            class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-xs outline-none focus:border-purple-500">
                    </label>
                </div>
                <label class="block text-xs font-semibold text-slate-700">Delivery Address
                    <textarea rows="2" x-model="rfqForm.delivery_address" required
                        class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-xs outline-none focus:border-purple-500"></textarea>
                </label>
                <label class="block text-xs font-semibold text-slate-700">Specifications
                    <textarea rows="2" x-model="rfqForm.specifications"
                        class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-xs outline-none focus:border-purple-500"></textarea>
                </label>
                <label class="block text-xs font-semibold text-slate-700">Payment Preference
                    <select x-model="rfqForm.payment_preference"
                        class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-xs outline-none focus:border-purple-500">
                        <option>Payment on Delivery</option><option>Full Advance</option>
                        <option>50% Advance, 50% on Delivery</option><option>Credit</option><option>Custom</option>
                    </select>
                </label>
                <label class="block text-xs font-semibold text-slate-700">Additional Notes
                    <textarea rows="2" x-model="rfqForm.notes"
                        class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-xs outline-none focus:border-purple-500"></textarea>
                </label>
            </div>
            <div class="flex justify-end gap-2 border-t border-slate-100 px-5 py-4">
                <button type="button" @click="rfqComposerOpen = false"
                    class="rounded-lg border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-700">Cancel</button>
                <button type="submit"
                    class="rounded-lg bg-purple-950 px-5 py-2.5 text-xs font-semibold text-white hover:bg-purple-800">Submit RFQ</button>
            </div>
        </form>
    </div>

    <!-- Notice -->
    <div x-show="showNotice" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-950/50 p-4"
        @click.self="showNotice = false">
        <div class="w-full max-w-sm rounded-xl bg-white p-5 text-center shadow-xl">
            <div class="text-3xl">✓</div>
            <h3 class="mt-2 font-bold text-purple-950"
                x-text="rfqSubmitted ? 'RFQ Submitted' : 'Please complete the RFQ'"></h3>
            <p class="mt-2 text-xs text-slate-500"
                x-text="rfqSubmitted ? 'Your RFQ has been prepared and sent to the selected supplier.' : 'Complete the supplier, quantity and delivery details before submitting.'"></p>
            <button @click="showNotice = false"
                class="mt-4 rounded-lg bg-purple-950 px-6 py-2 text-xs font-semibold text-white">
                Close
            </button>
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
            filtersOpen: false,
            detailsOpen: false,
            supplierProfileOpen: false,
            rfqComposerOpen: false,
            cartOpen: false,
            authPromptOpen: false,
            showNotice: false,
            rfqSubmitted: false,
            selectedMaterial: null,
            selectedSupplierProfile: null,
            cartStorageError: false,
            isAuthenticated: @js(auth()->check()),
            loginUrl: @js(route('login')),
            registerUrl: @js(url('/register')),
            currentPage: 1,
            perPage: 6,
            cart: [],
            rfqForm: {
                supplier: '',
                item: '',
                quantity: '',
                unit: 'yards',
                deadline: '',
                delivery_date: '',
                delivery_address: '',
                specifications: '',
                payment_preference: 'Payment on Delivery',
                notes: ''
            },

            suppliers: [{
                    name: 'Golden Textile Co.',
                    initials: 'GT',
                    location: 'Yangon, Myanmar',
                    verified: true,
                    categories: 'Cotton fabric, polyester fabric, woven labels',
                    description: 'Established garment textile supplier offering fabrics and trim products for local manufacturers.',
                    minimum: 'Available from 50 yards / 1,000 pieces'
                },
                {
                    name: 'Myanmar Fabrics Ltd.',
                    initials: 'MF',
                    location: 'Yangon, Myanmar',
                    verified: true,
                    categories: 'Polyester fabric, sewing thread',
                    description: 'Supplier of industrial fabric and sewing materials for garment and sportswear production.',
                    minimum: 'Available from 100 yards / 50 cones'
                },
                {
                    name: 'Star Accessories',
                    initials: 'SA',
                    location: 'Mandalay, Myanmar',
                    verified: true,
                    categories: 'Buttons, snaps and garment accessories',
                    description: 'Accessory manufacturer and distributor for standard and custom garment fasteners.',
                    minimum: 'Available from 300 pieces'
                },
                {
                    name: 'Quality Trims & Supply',
                    initials: 'QS',
                    location: 'Yangon, Myanmar',
                    verified: true,
                    categories: 'Zippers, sewing thread and trims',
                    description: 'Garment trim supplier serving apparel factories with zippers, thread and related supplies.',
                    minimum: 'Available from 200 pieces / 50 cones'
                }
            ],

            materials: [{
                    id: 1,
                    name: 'Premium Cotton Fabric',
                    category: 'Fabrics',
                    supplier: 'Golden Textile Co.',
                    price: 12500,
                    unit: 'yard',
                    minimum: '50 yards',
                    stock: '2,500 yards',
                    verified: true,
                    available: true,
                    icon: '▤'
                },
                {
                    id: 2,
                    name: 'Polyester Fabric',
                    category: 'Fabrics',
                    supplier: 'Myanmar Fabrics Ltd.',
                    price: 8500,
                    unit: 'yard',
                    minimum: '100 yards',
                    stock: '4,000 yards',
                    verified: true,
                    available: true,
                    icon: '▤'
                },
                {
                    id: 3,
                    name: 'Plastic Buttons - 4 Hole',
                    category: 'Buttons',
                    supplier: 'Star Accessories',
                    price: 150,
                    unit: 'piece',
                    minimum: '500 pieces',
                    stock: '15,000 pieces',
                    verified: true,
                    available: true,
                    icon: '◉'
                },
                {
                    id: 4,
                    name: 'Metal Zippers - 20 cm',
                    category: 'Zippers',
                    supplier: 'Quality Trims & Supply',
                    price: 450,
                    unit: 'piece',
                    minimum: '200 pieces',
                    stock: '8,000 pieces',
                    verified: true,
                    available: true,
                    icon: '↔'
                },
                {
                    id: 5,
                    name: 'Polyester Thread - White',
                    category: 'Threads',
                    supplier: 'Myanmar Fabrics Ltd.',
                    price: 3500,
                    unit: 'cone',
                    minimum: '100 cones',
                    stock: '6,500 cones',
                    verified: true,
                    available: true,
                    icon: '⌁'
                },
                {
                    id: 6,
                    name: 'Woven Garment Labels',
                    category: 'Labels',
                    supplier: 'Golden Textile Co.',
                    price: 80,
                    unit: 'piece',
                    minimum: '1,000 pieces',
                    stock: '20,000 pieces',
                    verified: true,
                    available: true,
                    icon: '▧'
                },
                {
                    id: 7,
                    name: 'Cotton Sewing Thread',
                    category: 'Threads',
                    supplier: 'Quality Trims & Supply',
                    price: 2800,
                    unit: 'cone',
                    minimum: '50 cones',
                    stock: '3,000 cones',
                    verified: false,
                    available: true,
                    icon: '⌁'
                },
                {
                    id: 8,
                    name: 'Metal Snap Buttons',
                    category: 'Buttons',
                    supplier: 'Star Accessories',
                    price: 220,
                    unit: 'piece',
                    minimum: '300 pieces',
                    stock: '9,000 pieces',
                    verified: true,
                    available: true,
                    icon: '◉'
                },
                {
                    id: 9,
                    name: 'Decorative Lace Trim',
                    category: 'Accessories',
                    supplier: 'Golden Textile Co.',
                    price: 1200,
                    unit: 'yard',
                    minimum: '100 yards',
                    stock: '1,200 yards',
                    verified: true,
                    available: true,
                    icon: '✧'
                },
            ],

            categoryIcons: {
                Fabrics: '▤',
                Threads: '⌁',
                Buttons: '◉',
                Zippers: '↔',
                Labels: '▧',
                Accessories: '✧'
            },

            init() {
                this.restoreCart();
            },

            get stats() {
                return [{
                        label: 'Suppliers shown',
                        value: this.suppliers.length,
                        note: 'Browse profiles'
                    },
                    {
                        label: 'Materials shown',
                        value: this.materials.length,
                        note: 'Current listings'
                    },
                    {
                        label: 'Verified suppliers',
                        value: this.suppliers.filter(supplier => supplier.verified).length,
                        note: 'In this marketplace'
                    },
                    {
                        label: 'RFQ selections',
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

                    return matchesSearch && matchesCategory &&
                        matchesSupplier && matchesVerified && matchesAvailable;
                });

                if (this.sortOrder === 'low') {
                    results.sort((a, b) => a.price - b.price);
                } else if (this.sortOrder === 'high') {
                    results.sort((a, b) => b.price - a.price);
                } else {
                    results.sort((a, b) => a.name.localeCompare(b.name));
                }

                return results;
            },

            get totalPages() {
                return Math.max(1, Math.ceil(this.filteredMaterials.length / this.perPage));
            },

            get paginatedMaterials() {
                const start = (Math.min(this.currentPage, this.totalPages) - 1) * this.perPage;
                return this.filteredMaterials.slice(start, start + this.perPage);
            },

            restoreCart() {
                try {
                    const savedCart = sessionStorage.getItem('supplierMarketplaceRfqCart');
                    if (!savedCart) return;

                    const parsedCart = JSON.parse(savedCart);
                    if (!Array.isArray(parsedCart)) {
                        throw new TypeError('Saved RFQ cart is not a list.');
                    }

                    this.cart = parsedCart.filter(item =>
                        item && this.materials.some(material => material.id === item.id)
                    );
                } catch (error) {
                    console.error('Unable to restore the saved RFQ cart.', error);
                    this.cartStorageError = true;
                }
            },

            persistCart() {
                try {
                    sessionStorage.setItem('supplierMarketplaceRfqCart', JSON.stringify(this.cart));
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
                        ...material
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
                this.rfqSubmitted = false;
                if (!this.cart.length) {
                    this.cartOpen = true;
                    return;
                }

                const firstItem = this.cart[0];
                this.rfqForm = {
                    supplier: firstItem.supplier,
                    item: this.cart.map(item => item.name).join(', '),
                    quantity: '',
                    unit: firstItem.unit,
                    deadline: '',
                    delivery_date: '',
                    delivery_address: '',
                    specifications: '',
                    payment_preference: 'Payment on Delivery',
                    notes: ''
                };
                this.cartOpen = false;
                this.rfqComposerOpen = true;
            },

            submitRfq() {
                if (!this.isAuthenticated) {
                    window.location.href = this.loginUrl;
                    return;
                }
                if (!this.rfqForm.supplier || !this.rfqForm.item ||
                    !Number.isInteger(Number(this.rfqForm.quantity)) ||
                    Number(this.rfqForm.quantity) < 1 ||
                    !this.rfqForm.deadline ||
                    !this.rfqForm.delivery_date ||
                    !this.rfqForm.delivery_address.trim()) {
                    this.showNotice = true;
                    return;
                }
                this.rfqComposerOpen = false;
                this.cart = [];
                this.persistCart();
                this.rfqSubmitted = true;
                this.showNotice = true;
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
            },
        };
    }
</script>
@endsection
