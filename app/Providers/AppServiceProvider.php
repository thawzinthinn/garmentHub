<?php

namespace App\Providers;

use App\Contracts\ClientProfileInterface;
use App\Contracts\AccessRequestInterface;
use App\Contracts\ColorInterface;
use App\Contracts\BusinessManagementInterface;
use App\Contracts\CommonTableInterface;
use App\Contracts\CustomerInterface;
use App\Contracts\ContactInquiryInterface;
use App\Contracts\MasterDataCategoryInterface;
use App\Contracts\MasterDataItemInterface;
use App\Contracts\MarketplaceMonitoringInterface;
use App\Contracts\ReportsAnalyticsInterface;
use App\Contracts\MediaInterface;
use App\Contracts\messageInterface;
use App\Contracts\OrganizationInterface;
use App\Contracts\permissionInterface;
use App\Contracts\PurchaseOrderInterface;
use App\Contracts\ShipmentDeliveryInterface;
use App\Contracts\GoodsReceivingInterface;
use App\Contracts\DamageReplacementInterface;
use App\Contracts\FinishedGoodsInterface;
use App\Contracts\SalesRecordInterface;
use App\Contracts\RawMaterialInterface;
use App\Contracts\RfqInterface;
use App\Contracts\roleInterface;
use App\Contracts\UserInterface;
use App\Repositories\ClientProfileRepository;
use App\Repositories\AccessRequestRepository;
use App\Contracts\ProductionPlanInterface;
use App\Repositories\ProductionPlanRepository;
use App\Contracts\WageLedgerInterface;
use App\Repositories\WageLedgerRepository;
use App\Repositories\ColorRepository;
use App\Repositories\BusinessManagementRepository;
use App\Repositories\CommonTableRepository;
use App\Repositories\CustomerRepository;
use App\Repositories\ContactInquiryRepository;
use App\Repositories\MasterDataCategoryRepository;
use App\Repositories\MasterDataItemRepository;
use App\Repositories\MarketplaceMonitoringRepository;
use App\Repositories\ReportsAnalyticsRepository;
use App\Repositories\MediaRepository;
use App\Repositories\messageRepository;
use App\Repositories\OrganizationRepository;
use App\Repositories\PurchaseOrderRepository;
use App\Repositories\ShipmentDeliveryRepository;
use App\Repositories\GoodsReceivingRepository;
use App\Repositories\DamageReplacementRepository;
use App\Repositories\FinishedGoodsRepository;
use App\Repositories\SalesRecordRepository;
use App\Repositories\RawMaterialRepository;
use App\Repositories\permissionRepository;
use App\Repositories\RfqRepository;
use App\Repositories\UserRepository;
use App\Repositories\roleRepository;
use App\Services\configFiles;
use App\Services\SupplierMaterialListings;
use Illuminate\Support\ServiceProvider;
use App\Contracts\SupplierMaterialListingInterface;
use App\Contracts\SupplierPaymentProfileInterface;
use App\Contracts\SupplierMarketplaceInterface;
use App\Contracts\SupplierManagementInterface;
use App\Repositories\SupplierMarketplaceRepository;
use App\Repositories\SupplierManagementRepository;
use App\Repositories\SupplierMaterialListingRepository;
use App\Repositories\SupplierPaymentProfileRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(roleInterface::class, roleRepository::class);
        $this->app->bind(permissionInterface::class, permissionRepository::class);
        $this->app->bind(UserInterface::class, UserRepository::class);
        $this->app->bind(messageInterface::class, messageRepository::class);
        $this->app->bind(OrganizationInterface::class, OrganizationRepository::class);
        $this->app->bind(ClientProfileInterface::class, ClientProfileRepository::class);
        $this->app->bind(CustomerInterface::class, CustomerRepository::class);
        $this->app->bind(ContactInquiryInterface::class, ContactInquiryRepository::class);
        $this->app->bind(ColorInterface::class, ColorRepository::class);
        $this->app->bind(CommonTableInterface::class, CommonTableRepository::class);
        $this->app->bind(MasterDataCategoryInterface::class, MasterDataCategoryRepository::class);
        $this->app->bind(MasterDataItemInterface::class, MasterDataItemRepository::class);
        $this->app->bind(MediaInterface::class, MediaRepository::class);
        $this->app->bind(configFiles::class);
        $this->app->bind(SupplierMaterialListingInterface::class,SupplierMaterialListingRepository::class);
        $this->app->bind(SupplierPaymentProfileInterface::class, SupplierPaymentProfileRepository::class);
        $this->app->bind(SupplierMarketplaceInterface::class, SupplierMarketplaceRepository::class);
        $this->app->bind(RfqInterface::class, RfqRepository::class);
        $this->app->bind(PurchaseOrderInterface::class, PurchaseOrderRepository::class);
        $this->app->bind(BusinessManagementInterface::class, BusinessManagementRepository::class);
        $this->app->bind(SupplierManagementInterface::class, SupplierManagementRepository::class);
        $this->app->bind(MarketplaceMonitoringInterface::class, MarketplaceMonitoringRepository::class);
        $this->app->bind(ReportsAnalyticsInterface::class, ReportsAnalyticsRepository::class);
        $this->app->bind(AccessRequestInterface::class, AccessRequestRepository::class);
        $this->app->bind(ProductionPlanInterface::class, ProductionPlanRepository::class);
        $this->app->bind(WageLedgerInterface::class, WageLedgerRepository::class);
        $this->app->bind(ShipmentDeliveryInterface::class, ShipmentDeliveryRepository::class);
        $this->app->bind(GoodsReceivingInterface::class, GoodsReceivingRepository::class);
        $this->app->bind(DamageReplacementInterface::class, DamageReplacementRepository::class);
        $this->app->bind(FinishedGoodsInterface::class, FinishedGoodsRepository::class);
        $this->app->bind(SalesRecordInterface::class, SalesRecordRepository::class);
        $this->app->bind(RawMaterialInterface::class, RawMaterialRepository::class);
    }

    public function boot(): void
    {
        require_once app_path('Support/helpers.php');

        view()->composer('layouts.app', function ($view): void {
            $user = auth()->user();
            $notificationData = $user
                ? app(SupplierMaterialListings::class)->getRecentNotificationData((int) $user->getKey())
                : ['recentNotifications' => collect(), 'unreadNotificationCount' => 0];

            $view->with($notificationData);
        });
    }
}
