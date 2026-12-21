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
                'contact_inquiry' => auth()->user()?->can('manage system permissions') ? route('admin.contact-messages.index') : null,
                'supplier_material_listing' => $supplierRoleSlug ? route('role.supplier.material-listings.index', ['roleSlug' => $supplierRoleSlug]) : null,
                'supplier_material_request' => $supplierRoleSlug ? route('supplier.material_requests.index', ['roleSlug' => $supplierRoleSlug]) : null,
                'supplier_damage_report' => $supplierRoleSlug ? route('role.damage-reports.show', ['roleSlug' => $supplierRoleSlug, 'receipt' => $notification->related_id]) : null,
                'supplier_payment_received' => $supplierRoleSlug ? route('purchase-orders.index', ['roleSlug' => $supplierRoleSlug]) : null,
                'supplier_payment_confirmation' => $supplierRoleSlug ? route('purchase-orders.index', ['roleSlug' => $supplierRoleSlug]) : null,
                'business_rfq_response' => $businessOwnerRoleSlug ? route('rfqs.index', ['roleSlug' => $businessOwnerRoleSlug]) : null,
                'business_rfq_decline' => $businessOwnerRoleSlug ? route('rfqs.index', ['roleSlug' => $businessOwnerRoleSlug]) : null,
                'business_employee_join_request' => $businessOwnerRoleSlug ? route('role.access-requests.index', ['roleSlug' => $businessOwnerRoleSlug]) : null,
                'business_material_request' => $businessOwnerRoleSlug ? route('role.low-stock-alerts.index', ['roleSlug' => $businessOwnerRoleSlug]) : null,
                'business_goods_receipt' => $businessOwnerRoleSlug ? route('role.goods-receipt-report.index', ['roleSlug' => $businessOwnerRoleSlug]) : null,
                'business_finished_goods_transfer' => $businessOwnerRoleSlug ? route('role.finished-goods.index', ['roleSlug' => $businessOwnerRoleSlug]) : null,
                'employer_production_plan' => $employerRoleSlug ? route('role.production-plans.index', ['roleSlug' => $employerRoleSlug]) : null,
                'employer_goods_receiving' => $employerRoleSlug ? route('role.goods-receiving.index', ['roleSlug' => $employerRoleSlug]) : null,
                'employer_wage_entry' => $employerRoleSlug ? route('role.employee-wages.index', ['roleSlug' => $employerRoleSlug]) : null,
                'employer_replacement_delivery' => $employerRoleSlug ? route('role.replacement-deliveries.index', ['roleSlug' => $employerRoleSlug]) : null,
                default => null,
            };
        };
        $notificationLabel = static fn ($type) => match ($type) {
            'supplier_material_listing' => 'Material listing',
            'supplier_material_request' => 'Material request',
            'supplier_damage_report' => 'Damage report',
            'supplier_payment_received' => 'Payment',
            'supplier_payment_confirmation' => 'Payment',
            'business_rfq_response' => 'RFQ response',
            'business_rfq_decline' => 'RFQ response',
            'business_employee_join_request' => 'Employee join request',
            'business_material_request' => 'Material request',
            'business_goods_receipt' => 'Goods receiving',
            'business_finished_goods_transfer' => 'Finished goods transfer',
            'employer_production_plan' => 'Production plan',
            'employer_goods_receiving' => 'Goods receiving',
            'employer_wage_entry' => 'Wage payment',
            'employer_replacement_delivery' => 'Replacement delivery',
            'contact_inquiry' => 'Contact message',
            default => 'Update',
        };
    @endphp

    <main class="min-h-[calc(100vh-4.5rem)] bg-[#f1f2f4] p-4 sm:p-6 lg:p-8">
        <div class="space-y-6">
            <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Notifications</h1>
                    <p class="mt-1 text-sm text-slate-500">Stay up to date with activity across your account and active roles.</p>
                </div>
            </header>

            <section class="space-y-3" aria-label="Notifications">
                @forelse ($notifications as $notification)
                    @php($url = $notificationLink($notification))
                    @php($savedAt = \Illuminate\Support\Carbon::parse($notification->created_at, 'UTC')->timezone('Asia/Yangon'))
                    <article data-notification-card data-is-read="{{ $notification->read_at ? 'true' : 'false' }}" data-read-url="{{ route('notifications.read-one', ['notification' => $notification->id]) }}" tabindex="{{ $notification->read_at ? '-1' : '0' }}" class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white px-4 py-4 shadow-sm transition sm:flex-row sm:items-center sm:px-5 {{ $notification->read_at ? '' : 'notification-unread cursor-pointer bg-[#F5F8FF] ring-1 ring-inset ring-[#005BFF]/20 hover:bg-[#EEF4FF] hover:shadow-md' }}">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full {{ in_array($notification->related_type, ['supplier_damage_report', 'business_material_request', 'employer_replacement_delivery']) ? 'bg-rose-50 text-rose-700' : (in_array($notification->related_type, ['supplier_payment_received', 'supplier_payment_confirmation', 'business_goods_receipt', 'employer_goods_receiving']) ? 'bg-emerald-50 text-emerald-700' : 'bg-[#EAF2FF] text-[#005BFF]') }}" aria-hidden="true">
                            @if (in_array($notification->related_type, ['supplier_damage_report', 'business_material_request', 'employer_replacement_delivery']))
                                <x-icon name="alert-triangle" class="h-5 w-5" />
                            @elseif (in_array($notification->related_type, ['supplier_payment_received', 'supplier_payment_confirmation', 'business_goods_receipt', 'employer_goods_receiving']))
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
                            <div class="flex items-center gap-2">
                                <h2 class="truncate font-semibold text-slate-900">{{ $notification->title }}</h2>
                                @unless ($notification->read_at)
                                    <span class="h-2 w-2 shrink-0 rounded-full bg-[#005BFF]" aria-label="Unread"></span>
                                @endunless
                            </div>
                            <p class="mt-1 line-clamp-2 text-sm leading-5 text-slate-500">{{ $notification->message }}</p>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3 sm:justify-end sm:border-l sm:border-t-0 sm:pl-4 sm:pt-0">
                            <time class="whitespace-nowrap text-xs text-slate-500" datetime="{{ $savedAt->toIso8601String() }}">Saved {{ $savedAt->diffForHumans() }}</time>
                            <div class="flex items-center gap-2">
                                @if ($url)
                                    <a data-notification-view href="{{ $url }}" class="inline-flex items-center rounded-full bg-slate-100 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-[#005BFF]">View</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-slate-200 bg-white px-6 py-14 text-center shadow-sm">
                        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#EAF2FF] text-[#005BFF]"><x-icon name="bell" class="h-6 w-6" /></span>
                        <h2 class="mt-4 font-semibold text-slate-900">You’re all caught up</h2>
                        <p class="mx-auto mt-1 max-w-sm text-sm leading-6 text-slate-500">There are no new notifications right now. Updates for your account will appear here.</p>
                    </div>
                @endforelse
            </section>
        </div>
    </main>
    <script>
        document.querySelectorAll('[data-notification-card].notification-unread').forEach(card => {
            const markAsRead = async () => {
                if (card.dataset.isRead === 'true') return true;
                try {
                    const response = await fetch(card.dataset.readUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        },
                    });
                    if (!response.ok) return false;
                    card.dataset.isRead = 'true';
                    card.classList.remove('notification-unread', 'cursor-pointer', 'bg-[#F5F8FF]', 'ring-1', 'ring-inset', 'ring-[#005BFF]/20', 'hover:bg-[#EEF4FF]', 'hover:shadow-md');
                    card.classList.add('bg-white');
                    card.querySelector('[aria-label="Unread"]')?.remove();
                    card.setAttribute('tabindex', '-1');
                    return true;
                } catch {
                    return false;
                }
            };

            card.addEventListener('click', async event => {
                const viewLink = event.target.closest('[data-notification-view]');
                if (viewLink) {
                    event.preventDefault();
                    const destination = viewLink.href;
                    await markAsRead();
                    window.location.assign(destination);
                    return;
                }
                if (!event.target.closest('a, button, form')) await markAsRead();
            });

            card.addEventListener('keydown', async event => {
                if (event.target === card && (event.key === 'Enter' || event.key === ' ')) {
                    event.preventDefault();
                    await markAsRead();
                }
            });
        });
    </script>
@endsection
