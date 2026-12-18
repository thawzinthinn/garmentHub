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

    public function employeeHasApprovedBusinessAccess(int $userId): bool
    {
        return $this->repository->employeeHasApprovedBusinessAccess($userId);
    }

    public function employeeBusinessAccessStatus(int $userId): string
    {
        return $this->repository->employeeBusinessAccessStatus($userId);
    }



    public function businessOwnerPurchaseOrderOverview(int $userId): array { return $this->repository->businessOwnerPurchaseOrderOverview($userId); }
}
