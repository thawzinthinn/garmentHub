<?php

namespace App\Providers;

use App\Models\ClientProfile;
use App\Models\Business;
use App\Models\BusinessAccessRequest;
use App\Models\AssignedProductionPlan;
use App\Models\CommonTable;
use App\Models\Customer;
use App\Models\MasterDataCategory;
use App\Models\MasterDataItem;
use App\Models\Organization;
use App\Models\Permission;
use App\Models\PurchaseOrder;
use App\Models\Rfq;
use App\Models\Quotation;
use App\Models\RfqRecipient;
use App\Models\Role;
use App\Models\SupplierMaterialListing;
use App\Models\SupplierPaymentProfile;
use App\Models\SupplierProfile;
use App\Models\User;
use App\Models\WageLedgerEntry;
use App\Models\RawMaterial;
use App\Models\ProductionPlanDailyOutput;
use App\Policies\ClientProfilePolicy;
use App\Policies\BusinessPolicy;
use App\Policies\BusinessAccessRequestPolicy;
use App\Policies\AssignedProductionPlanPolicy;
use App\Policies\CommonTablePolicy;
use App\Policies\CustomerPolicy;
use App\Policies\MasterDataCategoryPolicy;
use App\Policies\MasterDataItemPolicy;
use App\Policies\OrganizationPolicy;
use App\Policies\PermissionPolicy;
use App\Policies\PurchaseOrderPolicy;
use App\Policies\RfqPolicy;
use App\Policies\QuotationPolicy;
use App\Policies\RfqRecipientPolicy;
use App\Policies\RolePolicy;
use App\Policies\SupplierMaterialListingPolicy;
use App\Policies\SupplierPaymentProfilePolicy;
use App\Policies\SupplierManagementPolicy;
use App\Policies\UserPolicy;
use App\Policies\WageLedgerEntryPolicy;
use App\Policies\RawMaterialPolicy;
use App\Policies\ProductionPlanDailyOutputPolicy;
use App\Support\AdminDashboardAccess;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        User::class => UserPolicy::class,
        Role::class => RolePolicy::class,
        Permission::class => PermissionPolicy::class,
        Organization::class => OrganizationPolicy::class,
        ClientProfile::class => ClientProfilePolicy::class,
        Business::class => BusinessPolicy::class,
        BusinessAccessRequest::class => BusinessAccessRequestPolicy::class,
        AssignedProductionPlan::class => AssignedProductionPlanPolicy::class,
        CommonTable::class => CommonTablePolicy::class,
        Customer::class => CustomerPolicy::class,
        MasterDataCategory::class => MasterDataCategoryPolicy::class,
        MasterDataItem::class => MasterDataItemPolicy::class,
        Rfq::class => RfqPolicy::class,
        Quotation::class => QuotationPolicy::class,
        RfqRecipient::class => RfqRecipientPolicy::class,
        PurchaseOrder::class => PurchaseOrderPolicy::class,
        SupplierMaterialListing::class => SupplierMaterialListingPolicy::class,
        SupplierPaymentProfile::class => SupplierPaymentProfilePolicy::class,
        SupplierProfile::class => SupplierManagementPolicy::class,
        WageLedgerEntry::class => WageLedgerEntryPolicy::class,
        RawMaterial::class => RawMaterialPolicy::class,
        ProductionPlanDailyOutput::class => ProductionPlanDailyOutputPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        /*
         * Scope permission checks inside role-prefixed dashboards to the
         * selected role plus direct user permissions. This prevents a
         * permission inherited from another assigned role from leaking
         * into the active role's dashboard.
         */
        Gate::before(function (User $user, string $ability): ?bool {
            // Platform administrators retain access to manage suspended businesses.
            if ($user->hasPermissionTo('manage system permissions', 'web')) {
                return null;
            }

            $isWebPermission = Permission::query()
                ->where('guard_name', 'web')
                ->where('name', $ability)
                ->exists();

            if ($isWebPermission && $user->businesses()->exists()) {
                $hasAvailableBusiness = $user->businesses()
                    ->whereNotExists(function ($query): void {
                        $query->selectRaw('1')
                            ->from('master_data_items as status_items')
                            ->join('master_data_categories as status_categories', 'status_categories.id', '=', 'status_items.master_data_category_id')
                            ->whereColumn('status_items.id', 'businesses.business_status_id')
                            ->where('status_categories.key', 'business-status')
                            ->where('status_items.key', 'suspended');
                    })
                    ->exists();

                if (! $hasAvailableBusiness) {
                    abort(403, 'Your business account is suspended. Please contact the platform administrator for assistance.');
                }
            }

            if (! request()->routeIs('role.*')) {
                return null;
            }

            $activeRole = request()->attributes->get('activeRole');

            if (! $activeRole instanceof Role) {
                return null;
            }

            if (! $isWebPermission) {
                return null;
            }

            return $activeRole->hasPermissionTo($ability, 'web')
                || $user->hasDirectPermission($ability);
        });

        Gate::define('access-admin-dashboard', [AdminDashboardAccess::class, 'allows']);
    }
}
