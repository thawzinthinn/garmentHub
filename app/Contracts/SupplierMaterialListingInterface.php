<?php

namespace App\Contracts;

use App\Models\MaterialCatalog;
use App\Models\SupplierMaterialListing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

interface SupplierMaterialListingInterface extends BaseInterface
{
    public function getSupplierListings(int $supplierProfileId): Builder;

    public function hasListedMaterialCode(
        int $supplierProfileId,
        string $materialCode
    ): bool;

    public function findOrCreateMaterial(array $data): MaterialCatalog;

    public function getPendingReviewStatusId(): int;

    public function findSupplierListing(
        int $supplierProfileId,
        int $listingId
    ): ?SupplierMaterialListing;

    public function supplierListingNotifications(int $userId): Collection;

    public function syncListingDecisionNotifications(int $userId): void;

    public function markSupplierListingNotificationsRead(int $userId): int;

    public function syncSupplierWorkflowNotifications(int $userId): void;

    public function syncRelevantNotifications(int $userId): void;

    public function notificationsForUser(int $userId): Collection;

    public function markUserNotificationsRead(int $userId): int;

    public function markNotificationRead(int $userId, int $notificationId): int;

    public function unreadNotificationsCount(int $userId): int;
}
