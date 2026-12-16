@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
    @php
        $supplierRole = ($availableRoles ?? collect())->first(fn ($role) => strtolower($role->name) === 'supplier');
        $supplierRoleSlug = $supplierRole ? ($roleSlugs[$supplierRole->id] ?? null) : null;
        $businessOwnerRole = ($availableRoles ?? collect())->first(fn ($role) => strtolower($role->name) === 'business_owner');
        $businessOwnerRoleSlug = $businessOwnerRole ? ($roleSlugs[$businessOwnerRole->id] ?? null) : null;
        $employerRole = ($availableRoles ?? collect())->first(fn ($role) => strtolower($role->name) === 'employer');
        $employerRoleSlug = $employerRole ? ($roleSlugs[$employerRole->id] ?? null) : null;
        $notificationLink = static function ($notification) use ($supplierRoleSlug, $businessOwnerRoleSlug, $employerRoleSlug): ?string {
            return match ($notification->related_type) {
                'supplier_material_listing' => $supplierRoleSlug ? route('role.supplier.material-listings.index', ['roleSlug' => $supplierRoleSlug]) : null,
                'supplier_material_request' => $supplierRoleSlug ? route('supplier.material_requests.index', ['roleSlug' => $supplierRoleSlug]) : null,
                'supplier_damage_report' => $supplierRoleSlug ? route('role.damage-reports.show', ['roleSlug' => $supplierRoleSlug, 'receipt' => $notification->related_id]) : null,
                'supplier_payment_confirmation' => $supplierRoleSlug ? route('purchase-orders.index', ['roleSlug' => $supplierRoleSlug]) : null,
                'business_rfq_response' => $businessOwnerRoleSlug ? route('rfqs.index', ['roleSlug' => $businessOwnerRoleSlug]) : null,
                'business_rfq_decline' => $businessOwnerRoleSlug ? route('rfqs.index', ['roleSlug' => $businessOwnerRoleSlug]) : null,
                'business_employee_join_request' => $businessOwnerRoleSlug ? route('role.access-requests.index', ['roleSlug' => $businessOwnerRoleSlug]) : null,
                'business_material_request' => $businessOwnerRoleSlug ? route('role.low-stock-alerts.index', ['roleSlug' => $businessOwnerRoleSlug]) : null,
                'business_goods_receipt' => $businessOwnerRoleSlug ? route('role.goods-receipt-report.index', ['roleSlug' => $businessOwnerRoleSlug]) : null,
                'employer_production_plan' => $employerRoleSlug ? route('role.production-plans.index', ['roleSlug' => $employerRoleSlug]) : null,
                'employer_goods_receiving' => $employerRoleSlug ? route('role.goods-receiving.index', ['roleSlug' => $employerRoleSlug]) : null,
                'employer_replacement_delivery' => $employerRoleSlug ? route('role.replacement-deliveries.index', ['roleSlug' => $employerRoleSlug]) : null,
                default => null,
            };
        };
        $notificationLabel = static fn ($type) => match ($type) {
            'supplier_material_listing' => 'Material listing',
            'supplier_material_request' => 'Material request',
            'supplier_damage_report' => 'Damage report',
            'supplier_payment_confirmation' => 'Payment',
            'business_rfq_response' => 'RFQ response',
            'business_rfq_decline' => 'RFQ response',
            'business_employee_join_request' => 'Employee join request',
            'business_material_request' => 'Material request',
            'business_goods_receipt' => 'Goods receiving',
            'employer_production_plan' => 'Production plan',
            'employer_goods_receiving' => 'Goods receiving',
            'employer_replacement_delivery' => 'Replacement delivery',
            default => 'Update',
        };
    @endphp

    <main class="mx-auto max-w-5xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <header class="relative overflow-hidden rounded-2xl border border-violet-100 bg-gradient-to-br from-violet-50 via-white to-indigo-50/60 p-5 shadow-sm sm:p-7">
            <div class="absolute -right-10 -top-12 h-40 w-40 rounded-full bg-violet-100/60 blur-2xl" aria-hidden="true"></div>
            <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white text-violet-700 shadow-sm ring-1 ring-violet-100" aria-hidden="true"><x-icon name="bell" class="h-6 w-6" /></span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-violet-700">Your workspace</p>
                        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Notifications</h1>
                        <p class="mt-2 text-sm text-slate-600">Stay up to date with activity across your account and active roles.</p>
                    </div>
                </div>
                <div class="relative flex flex-wrap items-center gap-3 sm:justify-end">
                    <div class="rounded-xl border border-white/80 bg-white/80 px-4 py-2.5 shadow-sm">
                        <p class="text-xs font-medium text-slate-500">Unread</p>
                        <p class="mt-0.5 text-lg font-bold leading-5 text-violet-800">{{ number_format($unreadCount) }}</p>
                    </div>
                    @if ($unreadCount > 0)
                        <form method="POST" action="{{ route('notifications.read') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-violet-700 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-800 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2">
                                <span aria-hidden="true">✓</span> Mark all read
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </header>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-labelledby="notification-list-title">
            <div class="flex flex-col gap-2 border-b border-slate-100 bg-slate-50/70 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 id="notification-list-title" class="font-bold text-slate-900">Recent activity</h2>
                    <p class="mt-0.5 text-sm text-slate-500">Updates and actions that may need your attention.</p>
                </div>
                <span class="w-fit rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-600">{{ number_format($notifications->count()) }} {{ \Illuminate\Support\Str::plural('notification', $notifications->count()) }}</span>
            </div>

            @forelse ($notifications as $notification)
                @php($url = $notificationLink($notification))
                <article class="group relative flex flex-col gap-3 border-b border-slate-100 px-5 py-5 last:border-b-0 sm:flex-row sm:items-center sm:gap-4 sm:px-6 {{ $notification->read_at ? 'bg-white' : 'bg-violet-50/40' }}">
                    @unless ($notification->read_at)
                        <span class="absolute bottom-0 left-0 top-0 w-1 bg-violet-500" aria-hidden="true"></span>
                    @endunless
                    <span class="mt-0.5 flex h-11 w-11 shrink-0 items-center justify-center rounded-xl ring-1 ring-inset {{ in_array($notification->related_type, ['supplier_damage_report', 'business_material_request', 'employer_replacement_delivery']) ? 'bg-rose-50 text-rose-700 ring-rose-100' : (in_array($notification->related_type, ['supplier_payment_confirmation', 'business_goods_receipt', 'employer_goods_receiving']) ? 'bg-emerald-50 text-emerald-700 ring-emerald-100' : 'bg-violet-50 text-violet-700 ring-violet-100') }}" aria-hidden="true">
                        @if (in_array($notification->related_type, ['supplier_damage_report', 'business_material_request', 'employer_replacement_delivery']))
                            <x-icon name="alert-triangle" class="h-5 w-5" />
                        @elseif (in_array($notification->related_type, ['supplier_payment_confirmation', 'business_goods_receipt', 'employer_goods_receiving']))
                            <x-icon name="{{ in_array($notification->related_type, ['business_goods_receipt', 'employer_goods_receiving']) ? 'check-circle' : 'wallet' }}" class="h-5 w-5" />
                        @elseif (in_array($notification->related_type, ['supplier_material_request', 'business_rfq_response', 'business_rfq_decline']))
                            <x-icon name="mail" class="h-5 w-5" />
                        @elseif ($notification->related_type === 'employer_production_plan')
                            <x-icon name="activity" class="h-5 w-5" />
                        @elseif ($notification->related_type === 'business_employee_join_request')
                            <x-icon name="users" class="h-5 w-5" />
                        @else
                            <x-icon name="layers" class="h-5 w-5" />
                        @endif
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">{{ $notificationLabel($notification->related_type) }}</span>
                            @if (!$notification->read_at)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-violet-100 px-2 py-1 text-[11px] font-semibold text-violet-800"><span class="h-1.5 w-1.5 rounded-full bg-violet-600" aria-hidden="true"></span>Unread</span>
                            @endif
                            <time class="text-xs text-slate-500" datetime="{{ \Illuminate\Support\Carbon::parse($notification->created_at, 'UTC')->toIso8601String() }}">{{ \Illuminate\Support\Carbon::parse($notification->created_at, 'UTC')->timezone('Asia/Yangon')->format('j M Y, g:i A') }}</time>
                        </div>
                        <h3 class="mt-2 font-semibold text-slate-900">{{ $notification->title }}</h3>
                        <p class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $notification->message }}</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-2 self-end sm:self-center">
                        @if ($url)
                            <a href="{{ $url }}" class="inline-flex items-center gap-1.5 rounded-lg border border-violet-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-violet-700 transition hover:border-violet-300 hover:bg-violet-50 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2">
                                View details <span aria-hidden="true" class="transition-transform group-hover:translate-x-0.5">&rarr;</span>
                            </a>
                        @endif
                        @unless ($notification->read_at)
                            <form method="POST" action="{{ route('notifications.read-one', ['notification' => $notification->id]) }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">Mark read</button>
                            </form>
                        @endunless
                    </div>
                </article>
            @empty
                <div class="px-6 py-16 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-50 text-violet-600 ring-1 ring-inset ring-violet-100"><x-icon name="bell" class="h-6 w-6" /></span>
                    <h3 class="mt-4 font-semibold text-slate-900">You’re all caught up</h3>
                    <p class="mx-auto mt-1 max-w-sm text-sm leading-6 text-slate-500">There are no new notifications right now. Updates for your account will appear here.</p>
                </div>
            @endforelse
        </section>
    </main>
@endsection
