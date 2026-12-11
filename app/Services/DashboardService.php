<?php

namespace App\Services;

use App\Repositories\DashboardRepository;

/** Coordinates dashboard read models assembled by the repository. */
class DashboardService
{
    public function __construct(private readonly DashboardRepository $repository)
    {
    }

    public function dashboardHomeData(int $userId, bool $platformAdmin, bool $canViewReports): array
    {
        return [
            'businessOwnerOverview' => !$platformAdmin && $canViewReports
                ? $this->repository->businessOwnerPurchaseOrderOverview($userId)
                : ['total_value' => 0, 'total_orders' => 0, 'orders' => collect()],
            'platformCounts' => $platformAdmin ? $this->repository->platformCounts() : [],
            'platformNotifications' => $platformAdmin ? $this->repository->platformNotifications() : collect(),
        ];
    }



    public function businessOwnerPurchaseOrderOverview(int $userId): array { return $this->repository->businessOwnerPurchaseOrderOverview($userId); }
    public function businessOwnerPurchaseOrderData(\Illuminate\Http\Request $request, int $userId): array { return $this->repository->businessOwnerPurchaseOrderData($request, $userId); }
    public function businessOwnerRfqData(int $userId): array { return $this->repository->businessOwnerRfqData($userId); }
    public function supplierRfqData(int $userId): array { return $this->repository->supplierRfqData($userId); }
    public function marketplaceData(int $ownerId): array { return $this->repository->marketplaceData($ownerId); }
    public function businessManagementData(): array { return $this->repository->businessManagementData(); }
    public function supplierManagementData(): array { return $this->repository->supplierManagementData(); }
    public function marketplaceMonitoringData(): array { return $this->repository->marketplaceMonitoringData(); }
    public function reportsAnalyticsData(): array { return $this->repository->reportsAnalyticsData(); }
}
