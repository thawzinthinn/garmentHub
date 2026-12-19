<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\Web\ColorController;
use App\Http\Controllers\Web\CustomerController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\BusinessStatusController;
use App\Http\Controllers\Web\SupplierStatusController;
use App\Http\Controllers\Web\MessageController;
use App\Http\Controllers\Web\LandingContactController;
use App\Http\Controllers\Web\MasterDataCategoryController;
use App\Http\Controllers\Web\MasterDataItemController;
use App\Http\Controllers\Web\PaymentController;
use App\Http\Controllers\Web\PermissionController;
use App\Http\Controllers\Web\RfqController;
use App\Http\Controllers\Web\RoleController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\AddressController;
use App\Http\Controllers\Web\AddressLocationController;
use App\Http\Controllers\Web\SupplierMaterialListingController;
use App\Http\Controllers\Web\SupplierMaterialRequestController;
use App\Http\Controllers\Web\BusinessOwnerSupplierMarketplaceController;
use App\Http\Controllers\Web\PurchaseOrderController;
use App\Http\Controllers\Web\PlatformBusinessManagementController;
use App\Http\Controllers\Web\PlatformSupplierManagementController;
use App\Http\Controllers\Web\MarketplaceMonitoringController;
use App\Http\Controllers\Web\AccessRequestController;
use App\Http\Controllers\Web\ReportsAnalyticsController;
use App\Http\Controllers\Web\SupplierQuotationController;
use App\Http\Controllers\Web\SupplierPaymentProfileController;
use App\Http\Controllers\Web\SupplierMarketplaceController;
use App\Http\Controllers\Web\ProductionPlanController;
use App\Http\Controllers\Web\ShipmentDeliveryController;
use App\Http\Controllers\Web\GoodsReceivingController;
use App\Http\Controllers\Web\DamageReplacementController;
use App\Http\Controllers\Web\GoodsReceiptReportController;
use App\Http\Controllers\Web\RawMaterialController;
use App\Http\Controllers\Web\LowStockMaterialRequestController;
use App\Http\Controllers\Web\FinishedGoodsController;
use App\Http\Controllers\Web\WageLedgerController;
use App\Support\AdminDashboardAccess;
use App\Services\SupplierMarketplace;
use App\Models\SupplierProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (SupplierMarketplace $marketplace) {
    $suppliers = SupplierProfile::query()
        ->with('user.media')
        ->withCount(['materialListings as material_listings_count' => fn ($listings) =>
            $listings->whereDoesntHave('reviewStatus', fn ($status) => $status->where('key', 'rejected'))
        ])
        ->whereHas('status', fn ($status) => $status->where('key', 'active'))
        ->latest()
        ->take(6)
        ->get();

    $materials = $marketplace->getFeaturedPublicMaterialListings();

    $supplierCount = SupplierProfile::query()
        ->whereHas('status', fn ($status) => $status->where('key', 'active'))
        ->count();
    $materialCount = \App\Models\SupplierMaterialListing::query()
        ->whereHas('supplierProfile.status', fn ($status) => $status->where('key', 'active'))
        ->whereHas('reviewStatus', fn ($status) => $status->where('key', 'approved'))
        ->count();

    return view('home', compact('suppliers', 'materials', 'supplierCount', 'materialCount'));
})->name('home');

Route::post('/contact-messages', [LandingContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact-messages.store');

Route::middleware(['auth', 'share.active.role', 'can:manage system permissions'])
    ->prefix('platform-admin/contact-messages')
    ->name('admin.contact-messages.')
    ->group(function (): void {
        Route::get('/', [LandingContactController::class, 'index'])->name('index');
    });

Route::get('/supplier-marketplace', [
    SupplierMarketplaceController::class,
    'index'
])->name('supplier.marketplace.public');

Route::get('/materials', [SupplierMarketplaceController::class, 'materials'])
    ->name('materials.public');


/*
|--------------------------------------------------------------------------
| RFQ Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    Route::post('/employee/join-requests', [AccessRequestController::class, 'requestToJoin'])
        ->name('employee.join-requests.store');

    Route::get('/notifications', [SupplierMaterialListingController::class, 'notificationCenter'])
        ->middleware('share.active.role')
        ->name('notifications.index');
    Route::post('/notifications/read', [SupplierMaterialListingController::class, 'markAllNotificationsRead'])
        ->middleware('share.active.role')
        ->name('notifications.read');
    Route::post('/notifications/{notification}/read', [SupplierMaterialListingController::class, 'markNotificationRead'])
        ->whereNumber('notification')
        ->middleware('share.active.role')
        ->name('notifications.read-one');

    Route::get('/customers', [CustomerController::class, 'index'])
        ->name('customers.index');

    Route::post('/customers', [CustomerController::class, 'createCustomer'])
        ->name('customers.store');

    Route::put('/customers/{id}', [CustomerController::class, 'updateCustomer'])
        ->whereNumber('id')
        ->name('customers.update');

    Route::delete('/customers/{id}', [CustomerController::class, 'deleteCustomer'])
        ->whereNumber('id')
        ->name('customers.destroy');

    Route::post('/rfqs', [RfqController::class, 'store'])
        ->name('rfqs.store');

    Route::delete('/rfqs/{id}', [RfqController::class, 'destroy'])
        ->whereNumber('id')
        ->name('rfqs.destroy');

    Route::post('/rfqs/{id}/payment-records', [RfqController::class, 'recordPayment'])
        ->whereNumber('id')
        ->name('rfqs.payment-records.store');

    Route::prefix('supplier')->name('supplier.')->group(function (): void {
        Route::post('/quotations', [SupplierQuotationController::class, 'submitQuotation'])
            ->name('quotations.store');

        Route::post('/payment-records/{id}/review', [RfqController::class, 'reviewPayment'])
            ->whereNumber('id')
            ->name('payment-records.review');

        Route::post('/rfq-recipients/{rfqRecipient}/decline', [SupplierQuotationController::class, 'decline'])
            ->whereNumber('rfqRecipient')
            ->name('rfqs.decline');
    });

});


// TEMPORARY: authentication is bypassed so the dashboard UI can be worked on
// without signing in. Restore authentication when the UI is done.
Route::get('/owner-dashboard', function () {
    if (!auth()->check()) {
        $previewUser = \App\Models\User::query()->first();

        abort_unless(
            $previewUser,
            404,
            'Create at least one user to preview the dashboard.'
        );

        auth()->setUser($previewUser);
    }

    return view('business_owner.business_owner_dashboard');
})->name('owner.dashboard');


// Language Switching
Route::get('/language', function (Request $request) {
    $locale = $request->query('locale');

    abort_unless(in_array($locale, ['en', 'my']), 404);

    session(['locale' => $locale]);

    return redirect()->back();
})->name('language.switch');


Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified', 'can:access-admin-dashboard'])
    ->name('dashboard');


Route::post('/active-role', function (Request $request) {
    $validated = $request->validate([
        'role_id' => ['required', 'integer'],
    ]);

    $role = AdminDashboardAccess::assignedRoles($request->user())
        ->firstWhere('id', (int) $validated['role_id']);

    abort_unless($role, 403);

    $request->session()->put('active_role_id', $role->getKey());

    return redirect()->route('role.dashboard', [
        'roleSlug' => AdminDashboardAccess::slugFor($role),
    ]);
})->middleware('auth')->name('active-role.update');


/*
|--------------------------------------------------------------------------
| Role-Based Dashboard Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'resolve.role.dashboard', 'share.active.role'])
    ->prefix('{roleSlug}')
    ->where(['roleSlug' => '[A-Za-z0-9][A-Za-z0-9-]*'])
    ->name('role.')
    ->group(function () {

        Route::get('/dashboard', DashboardController::class)
            ->middleware('verified')
            ->name('dashboard');

        Route::get('/platform-business-management', [
            PlatformBusinessManagementController::class,
            'index',
        ])->name('platform-business-management.index');

        Route::get('/platform-supplier-management', [
            PlatformSupplierManagementController::class,
            'index',
        ])->name('platform-supplier-management.index');

        Route::get('/marketplace-monitoring', [
            MarketplaceMonitoringController::class,
            'index',
        ])->name('marketplace-monitoring.index');

        Route::post('/marketplace-monitoring/listings/{listing}/remove', [
            MarketplaceMonitoringController::class,
            'removeListing',
        ])->whereNumber('listing')->middleware('can:manage system permissions')->name('marketplace-monitoring.listings.remove');

        Route::post('/marketplace-monitoring/listings/{listing}/approve', [
            MarketplaceMonitoringController::class,
            'approveListing',
        ])->whereNumber('listing')->middleware('can:manage system permissions')->name('marketplace-monitoring.listings.approve');

        Route::get('/reports-activity-logs/export', [
            ReportsAnalyticsController::class,
            'export',
        ])->name('reports-activity-logs.export');

        Route::get('/reports-activity-logs', function (Request $request, string $roleSlug) {
            $dashboardUrl = route('role.dashboard', ['roleSlug' => $roleSlug] + $request->query());

            return redirect()->to($dashboardUrl . '#platform-reports');
        })->name('reports-activity-logs.index');

        Route::get('/access-requests', [
            AccessRequestController::class,
            'index',
        ])->name('access-requests.index');

        Route::patch('/access-requests/{accessRequest}', [
            AccessRequestController::class,
            'review',
        ])->whereNumber('accessRequest')->name('access-requests.review');

        Route::delete('/employees/{employee}', [AccessRequestController::class, 'removeEmployee'])
            ->whereNumber('employee')->name('employees.remove');

        Route::get('/production-plans', [ProductionPlanController::class, 'index'])
            ->name('production-plans.index');

        Route::get('/production-plans/create', [ProductionPlanController::class, 'createPage'])
            ->name('production-plans.create');
        Route::get('/production-plans/{plan}', [ProductionPlanController::class, 'showPlan'])
            ->whereNumber('plan')->name('production-plans.show');
        Route::post('/production-plans', [ProductionPlanController::class, 'store'])
            ->middleware('can:view manufacturing')->name('production-plans.store');
        Route::put('/production-plans/{plan}', [ProductionPlanController::class, 'update'])
            ->whereNumber('plan')->middleware('can:view manufacturing')->name('production-plans.update');
        Route::delete('/production-plans/{plan}', [ProductionPlanController::class, 'destroy'])
            ->whereNumber('plan')->middleware('can:view manufacturing')->name('production-plans.destroy');
        Route::post('/production-plans/{plan}/daily-output', [ProductionPlanController::class, 'recordOutput'])
            ->whereNumber('plan')->name('production-plans.daily-output');
        Route::post('/production-plans/{plan}/material-usage', [ProductionPlanController::class, 'recordMaterialUsage'])
            ->whereNumber('plan')->name('production-plans.material-usage');
        Route::post('/production-plans/{plan}/progress', [ProductionPlanController::class, 'recordProgress'])
            ->whereNumber('plan')->name('production-plans.progress');
        Route::get('/employee-wages', [WageLedgerController::class, 'index'])
            ->name('employee-wages.index');
        Route::post('/employee-wages/{entry}/accept', [WageLedgerController::class, 'acceptEntry'])
            ->whereNumber('entry')->name('employee-wages.accept');
        Route::post('/employee-wages', [WageLedgerController::class, 'store'])
            ->name('employee-wages.store');
        Route::put('/employee-wages/{entry}', [WageLedgerController::class, 'updateEntry'])
            ->whereNumber('entry')->name('employee-wages.update');
        Route::delete('/employee-wages/{entry}', [WageLedgerController::class, 'destroyEntry'])
            ->whereNumber('entry')->name('employee-wages.destroy');

        // Profile
        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile');

        Route::patch('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::post('/profile/image', [ProfileController::class, 'updateImage'])
            ->name('profile.image.update');

        Route::delete('/profile/image', [ProfileController::class, 'deleteImage'])
            ->name('profile.image.delete');

        Route::delete('/profile', [ProfileController::class, 'destroy'])
            ->name('profile.destroy');

        Route::patch('/profile/supplier', [
            ProfileController::class,
            'updateSupplierProfile'
        ])->name('profile.supplier.update');


        // Two-Factor Authentication
        Route::prefix('two-factor')
            ->name('twofactor.')
            ->group(function () {

            Route::get('/setup', [TwoFactorController::class, 'setup'])
                ->name('setup');

            Route::post('/enable', [TwoFactorController::class, 'enable'])
                ->name('enable');

            Route::post('/disable', [TwoFactorController::class, 'disable'])
                ->name('disable');
        });


        // User Management
        Route::prefix('users')
            ->name('users.')
            ->middleware('can:manage users')
            ->group(function () {

            Route::get('/', [UserController::class, 'index'])
                ->name('index');

            Route::get('/create', [UserController::class, 'create'])
                ->name('create');

            Route::post('/', [UserController::class, 'store'])
                ->name('store');

            Route::get('/{user}', [UserController::class, 'show'])
                ->name('show');

            Route::get('/{user}/edit', [UserController::class, 'edit'])
                ->name('edit');

            Route::put('/{user}', [UserController::class, 'update'])
                ->name('update');

            Route::delete('/{user}', [UserController::class, 'destroy'])
                ->name('destroy');
        });


        // Role Management
        Route::prefix('roles')
            ->name('roles.')
            ->middleware('can:manage roles')
            ->group(function () {

            Route::get('/', [RoleController::class, 'index'])
                ->name('index');

            Route::get('/create', [RoleController::class, 'create'])
                ->name('create');

            Route::post('/', [RoleController::class, 'store'])
                ->name('store');

            Route::get('/{role}/edit', [RoleController::class, 'edit'])
                ->name('edit');

            Route::put('/{role}', [RoleController::class, 'update'])
                ->name('update');

            Route::delete('/{role}', [RoleController::class, 'destroy'])
                ->name('destroy');
        });


        // Permission Management
        Route::prefix('permissions')
            ->name('permissions.')
            ->middleware('can:manage permissions')
            ->group(function () {

            Route::get('/', [PermissionController::class, 'index'])
                ->name('index');

            Route::get('/create', [PermissionController::class, 'create'])
                ->name('create');

            Route::post('/', [PermissionController::class, 'store'])
                ->name('store');

            Route::get('/{permission}/edit', [PermissionController::class, 'edit'])
                ->name('edit');

            Route::put('/{permission}', [PermissionController::class, 'update'])
                ->name('update');

            Route::delete('/{permission}', [PermissionController::class, 'destroy'])
                ->name('destroy');
        });


        // Business Status
        Route::post('/businesses/{business}/status', [BusinessStatusController::class, 'updateStatus'])
            ->whereNumber('business')
            ->middleware('can:manage system permissions')
            ->name('businesses.status.update');

        Route::post('/suppliers/{supplier}/status', [SupplierStatusController::class, 'updateStatus'])
            ->whereNumber('supplier')
            ->middleware('can:manage system permissions')
            ->name('suppliers.status.update');


        // Supplier Material Listings
        Route::post(
            '/supplier-material-listings/notifications/read',
            [SupplierMaterialListingController::class, 'markNotificationsRead']
        )
            ->middleware('can:manage material listings')
            ->name('supplier.material-listings.notifications.read');

        Route::get(
            '/supplier-material-listings',
            [SupplierMaterialListingController::class, 'index']
        )
            ->middleware('can:manage material listings')
            ->name('supplier.material-listings.index');

        Route::post(
            '/supplier-material-listings',
            [SupplierMaterialListingController::class, 'store']
        )
            ->middleware('can:manage material listings')
            ->name('supplier.material-listings.store');

        Route::put(
            '/supplier-material-listings/{listing}',
            [SupplierMaterialListingController::class, 'update']
        )
            ->whereNumber('listing')
            ->middleware('can:manage material listings')
            ->name('supplier.material-listings.update');

        Route::delete(
            '/supplier-material-listings/{listing}',
            [SupplierMaterialListingController::class, 'destroy']
        )
            ->middleware('can:manage material listings')
            ->name('supplier.material-listings.destroy');


        // Colors
        Route::get('/colors', [ColorController::class, 'index'])
            ->name('colors.index');

        Route::post('/colors', [ColorController::class, 'store'])
            ->name('colors.store');


        /*
        |--------------------------------------------------------------------------
        | Generic Dashboard Module Route
        |--------------------------------------------------------------------------
        */

        Route::get('/shipments-delivery', [ShipmentDeliveryController::class, 'index'])
            ->middleware('can:view shipments and delivery')->name('shipments-delivery.index');
        Route::get('/shipments-delivery/{quotation}', [ShipmentDeliveryController::class, 'details'])
            ->whereNumber('quotation')->middleware('can:view shipments and delivery')->name('shipments-delivery.show');
        Route::post('/shipments-delivery/{quotation}/transfer', [ShipmentDeliveryController::class, 'transfer'])
            ->whereNumber('quotation')->middleware('can:view shipments and delivery')->name('shipments-delivery.transfer');
        Route::post('/shipments-delivery/{quotation}/response', [ShipmentDeliveryController::class, 'respond'])
            ->whereNumber('quotation')->middleware('can:view shipments and delivery')->name('shipments-delivery.response');
        Route::get('/damage-reports', [DamageReplacementController::class, 'supplierIndex'])
            ->middleware('can:view shipments and delivery')->name('damage-reports.index');
        Route::get('/damage-reports/{receipt}', [DamageReplacementController::class, 'supplierShow'])
            ->whereNumber('receipt')->middleware('can:view shipments and delivery')->name('damage-reports.show');
        Route::post('/damage-reports/{receipt}/replacement-deliveries', [DamageReplacementController::class, 'storeSupplierDelivery'])
            ->whereNumber('receipt')->middleware('can:view shipments and delivery')->name('damage-reports.deliveries.store');
        Route::post('/damage-reports/deliveries/{delivery}/transfer', [DamageReplacementController::class, 'transferSupplierDelivery'])
            ->whereNumber('delivery')->middleware('can:view shipments and delivery')->name('damage-reports.deliveries.transfer');

        Route::get('/goods-receiving', [GoodsReceivingController::class, 'index'])
            ->middleware('can:view goods receiving')->name('goods-receiving.index');
        Route::get('/goods-receipt-report', [GoodsReceiptReportController::class, 'index'])
            ->middleware('can:view goods receiving')->name('goods-receipt-report.index');
        Route::get('/goods-receipt-report/{receipt}/review', [GoodsReceiptReportController::class, 'reviewPage'])
            ->whereNumber('receipt')->middleware('can:view goods receiving')->name('goods-receipt-report.review');
        Route::post('/goods-receipt-report/{receipt}/review-damage', [GoodsReceiptReportController::class, 'reviewDamage'])
            ->whereNumber('receipt')->middleware('can:view goods receiving')->name('goods-receipt-report.review-damage');
        Route::get('/goods-receiving/{quotation}', [GoodsReceivingController::class, 'details'])
            ->whereNumber('quotation')->middleware('can:view goods receiving')->name('goods-receiving.show');
        Route::post('/goods-receiving/{quotation}/receive', [GoodsReceivingController::class, 'confirm'])
            ->whereNumber('quotation')->middleware('can:view goods receiving')->name('goods-receiving.receive');
        Route::get('/replacement-deliveries', [DamageReplacementController::class, 'employeeIndex'])
            ->middleware('can:view goods receiving')->name('replacement-deliveries.index');
        Route::get('/replacement-deliveries/{delivery}', [DamageReplacementController::class, 'employeeShow'])
            ->whereNumber('delivery')->middleware('can:view goods receiving')->name('replacement-deliveries.show');
        Route::post('/replacement-deliveries/{delivery}/receive', [DamageReplacementController::class, 'receive'])
            ->whereNumber('delivery')->middleware('can:view goods receiving')->name('replacement-deliveries.receive');

        Route::get('/raw-materials', [RawMaterialController::class, 'index'])
            ->middleware('can:view raw materials')->name('raw-materials.index');
        Route::get('/production-manager-low-stock-alerts', [RawMaterialController::class, 'lowStockAlerts'])
            ->middleware('can:view low stock alerts')->name('employee-low-stock-alerts.index');
        Route::get('/raw-materials/history', [RawMaterialController::class, 'history'])
            ->middleware('can:view raw materials')->name('raw-materials.history.all');
        Route::get('/raw-materials/{material}/history', [RawMaterialController::class, 'history'])
            ->whereNumber('material')->middleware('can:view raw materials')->name('raw-materials.history');
        Route::get('/raw-materials/{material}/request', [LowStockMaterialRequestController::class, 'createRequest'])
            ->whereNumber('material')->middleware('can:view raw materials')->name('raw-materials.request.create');
        Route::post('/raw-materials/{material}/request', [LowStockMaterialRequestController::class, 'storeRequest'])
            ->whereNumber('material')->middleware('can:view raw materials')->name('raw-materials.request.store');
        Route::get('/low-stock-alerts', [LowStockMaterialRequestController::class, 'alertsIndex'])
            ->middleware('can:view inventory')->name('low-stock-alerts.index');
        Route::get('/low-stock-alerts/{requestId}', [LowStockMaterialRequestController::class, 'requestDetails'])
            ->whereNumber('requestId')->middleware('can:view inventory')->name('low-stock-alerts.show');
        Route::get('/low-stock-alerts/{requestId}/marketplace', [LowStockMaterialRequestController::class, 'toMarketplace'])
            ->whereNumber('requestId')->middleware('can:view inventory')->name('low-stock-alerts.marketplace');
        Route::get('/finished-goods', [FinishedGoodsController::class, 'index'])
            ->name('finished-goods.index');
        Route::get('/finished-goods/products/{productKey}', [FinishedGoodsController::class, 'productHistory'])
            ->name('finished-goods.product-history');
        Route::post('/finished-goods/{plan}/transfer', [FinishedGoodsController::class, 'transfer'])
            ->whereNumber('plan')->name('finished-goods.transfer');
        Route::post('/finished-goods/{plan}/{decision}', [FinishedGoodsController::class, 'respond'])
            ->whereNumber('plan')->whereIn('decision', ['accept', 'reject'])->name('finished-goods.respond');

        Route::get('/{module}', [
            DashboardController::class,
            'showModule'
        ])
            ->whereIn('module', [
                'supplier-material-listings',
                'quotations',

                'customers',
                'sales',
                'sales-history',

                'employees',
                'employee-wages',
                'inventory-overview',
                'low-stock-alerts',
                'inventory',
                'finished-goods',
                'products',
                'stock-movements',

                // Employer / Production Manager Purchase Orders
                'inventory-purchase-orders',
                'manufacturing',
                'payments',
                'payment-history',
                'expenses',
                'reports',
                'business-profile',
                'production-tasks',
                'production-progress',
                'material-usage',
                'quality-control',
                'daily-reports',
            ])
            ->name('module');

    }); // Closes the role-based dashboard route group

Route::middleware(['auth', 'resolve.role.dashboard', 'share.active.role'])
    ->prefix('{roleSlug}')
    ->where(['roleSlug' => '[A-Za-z0-9][A-Za-z0-9-]*'])
    ->group(function (): void {
        Route::get('/supplier-material-requests', [SupplierMaterialRequestController::class, 'index'])
            ->name('supplier.material_requests.index');

        Route::get('/supplier-payment-profile', [SupplierPaymentProfileController::class, 'index'])
            ->name('supplier.payment_profiles.index');
        Route::get('/supplier-payment-profile/create', [SupplierPaymentProfileController::class, 'create'])
            ->name('supplier.payment_profiles.create');
        Route::post('/supplier-payment-profile', [SupplierPaymentProfileController::class, 'store'])
            ->name('supplier.payment_profiles.store');
        Route::get('/supplier-payment-profile/{profile}', [SupplierPaymentProfileController::class, 'show'])
            ->whereNumber('profile')->name('supplier.payment_profiles.show');
        Route::get('/supplier-payment-profile/{profile}/edit', [SupplierPaymentProfileController::class, 'edit'])
            ->whereNumber('profile')->name('supplier.payment_profiles.edit');
        Route::put('/supplier-payment-profile/{profile}', [SupplierPaymentProfileController::class, 'update'])
            ->whereNumber('profile')->name('supplier.payment_profiles.update');
    });

Route::middleware(['auth', 'resolve.role.dashboard', 'share.active.role'])
    ->prefix('{roleSlug}')
    ->where(['roleSlug' => '[A-Za-z0-9][A-Za-z0-9-]*'])
    ->group(function (): void {
        Route::get('/purchase-orders', [PurchaseOrderController::class, 'index'])
            ->name('purchase-orders.index');

        Route::get('/purchase-history', [PurchaseOrderController::class, 'index'])
            ->name('purchase-history.index');
    });

Route::middleware(['auth', 'resolve.role.dashboard', 'share.active.role'])
    ->prefix('{roleSlug}')
    ->where(['roleSlug' => '[A-Za-z0-9][A-Za-z0-9-]*'])
    ->group(function (): void {
        Route::get('/supplier-marketplace', [
            BusinessOwnerSupplierMarketplaceController::class,
            'index',
        ])
            ->name('supplier.marketplace.index');

    Route::get('/rfqs/create', [BusinessOwnerSupplierMarketplaceController::class, 'createRfq'])
        ->name('rfqs.create');
    });

Route::middleware(['auth', 'resolve.role.dashboard', 'share.active.role'])
    ->prefix('{roleSlug}')
    ->where(['roleSlug' => '[A-Za-z0-9][A-Za-z0-9-]*'])
    ->group(function (): void {
        Route::get('/rfqs', [RfqController::class, 'index'])
            ->name('rfqs.index');

        Route::get('/rfqs/{id}/payment', [RfqController::class, 'paymentPage'])
            ->whereNumber('id')
            ->name('rfqs.payment');
    });


/*
|--------------------------------------------------------------------------
| Dynamic Master Data CRUD
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'share.active.role',
    'can:manage master data'
])->group(function () {

    Route::prefix('master-data-categories')
        ->name('master-data-categories.')
        ->group(function () {

            Route::get('/create', [MasterDataCategoryController::class, 'createPage'])
                ->name('create');

            Route::get('/', [MasterDataCategoryController::class, 'index'])
                ->name('index');

            Route::get('/{id}', [MasterDataCategoryController::class, 'show'])
                ->name('show');

            Route::get('/{id}/edit', [MasterDataCategoryController::class, 'editPage'])
                ->name('edit');

            Route::post('/', [MasterDataCategoryController::class, 'store'])
                ->name('store');

            Route::put('/{id}', [MasterDataCategoryController::class, 'update'])
                ->name('update');

            Route::delete('/{id}', [MasterDataCategoryController::class, 'destroy'])
                ->name('destroy');
        });


    Route::prefix('master-data-items')
        ->name('master-data-items.')
        ->group(function () {

            Route::get('/create', [MasterDataItemController::class, 'createPage'])
                ->name('create');

            Route::get('/', [MasterDataItemController::class, 'index'])
                ->name('index');

            Route::get('/{id}', [MasterDataItemController::class, 'show'])
                ->name('show');

            Route::get('/{id}/edit', [MasterDataItemController::class, 'editPage'])
                ->name('edit');

            Route::post('/', [MasterDataItemController::class, 'store'])
                ->name('store');

            Route::put('/{id}', [MasterDataItemController::class, 'update'])
                ->name('update');

            Route::delete('/{id}', [MasterDataItemController::class, 'destroy'])
                ->name('destroy');
        });
});


/*
|--------------------------------------------------------------------------
| Profile Image Routes
|--------------------------------------------------------------------------
*/

Route::get('/profile/image/{user}', [ProfileController::class, 'image'])
    ->middleware('auth')
    ->name('profile.image');

Route::get('/supplier-profile-image/{user}', [
    ProfileController::class,
    'supplierImage'
])->name('supplier.profile-image');

Route::get('/business-owner-profile-image/{user}', [
    ProfileController::class,
    'businessOwnerImage'
])->name('business-owner.profile-image');


/*
|--------------------------------------------------------------------------
| Legacy Profile Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'share.active.role'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::post('/profile/image', [ProfileController::class, 'updateImage'])
        ->name('profile.image.update');

    Route::delete('/profile/image', [ProfileController::class, 'deleteImage'])
        ->name('profile.image.delete');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| Legacy User, Role and Permission Redirects
|--------------------------------------------------------------------------
*/

foreach ([
    'users' => 'manage users',
    'roles' => 'manage roles',
    'permissions' => 'manage permissions',
] as $resource => $permission) {

    Route::any("/{$resource}/{path?}", function (Request $request, ?string $path = null) use ($resource) {

        $role = AdminDashboardAccess::activeRole($request->user());

        abort_unless($role, 403);

        $suffix = $path === null || $path === ''
            ? ''
            : '/' . implode(
                '/',
                array_map('rawurlencode', explode('/', trim($path, '/')))
            );

        $target = '/' . AdminDashboardAccess::slugFor($role) . "/{$resource}{$suffix}";

        $query = $request->getQueryString();

        return redirect()->to(
            $query ? "{$target}?{$query}" : $target,
            307
        );

    })
        ->where('path', '.*')
        ->middleware([
            'auth',
            'share.active.role',
            "can:{$permission}"
        ])
        ->name("legacy.{$resource}");
}


/*
|--------------------------------------------------------------------------
| Messages
|--------------------------------------------------------------------------
*/

Route::prefix('messages')
    ->name('messages.')
    ->middleware(['auth', 'can:manage messages'])
    ->group(function () {

        Route::get('/', [MessageController::class, 'index'])
            ->name('index');

        Route::get('/create', [MessageController::class, 'create'])
            ->name('create');

        Route::post('/', [MessageController::class, 'store'])
            ->name('store');

        Route::get('/{message}/edit', [MessageController::class, 'edit'])
            ->name('edit');

        Route::put('/{message}', [MessageController::class, 'update'])
            ->name('update');

        Route::delete('/{message}/{key}', [MessageController::class, 'destroy'])
            ->name('destroy');
    });


/*
|--------------------------------------------------------------------------
| Payments
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/payment/select', [PaymentController::class, 'showPaymentForm'])
        ->name('payment.select');

    Route::post('/payment/process', [PaymentController::class, 'processPayment'])
        ->name('payment.process');

    Route::get('/payment/success', [PaymentController::class, 'paymentSuccess'])
        ->name('payment.success');

    Route::get('/payment/cancel', [PaymentController::class, 'paymentCancel'])
        ->name('payment.cancel');
});


/*
|--------------------------------------------------------------------------
| Addresses and Address Locations
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::resource('addresses', AddressController::class)
        ->only([
            'index',
            'create',
            'store',
            'edit',
            'update',
            'destroy'
        ]);

    Route::prefix('address-locations')
        ->name('address-locations.')
        ->group(function () {

            Route::get('/countries/{country}/states', [
                AddressLocationController::class,
                'states'
            ])->name('states');

            Route::get('/states/{state}/districts', [
                AddressLocationController::class,
                'districts'
            ])->name('districts');

            Route::get('/districts/{district}/townships', [
                AddressLocationController::class,
                'townships'
            ])->name('townships');

            Route::get('/townships/{township}/wards', [
                AddressLocationController::class,
                'wards'
            ])->name('wards');
        });
});


require __DIR__ . '/auth.php';
