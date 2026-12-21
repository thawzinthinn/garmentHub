<?php

namespace App\Services;

use App\Contracts\SupplierMaterialListingInterface;
use App\Models\Color;
use App\Models\MaterialCategory;
use App\Models\MasterDataCategory;
use App\Models\MasterDataItem;
use App\Models\MeasurementUnit;
use App\Models\SupplierMaterialListing;
use App\Models\SupplierProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SupplierMaterialListings extends Common
{
    protected SupplierMaterialListingInterface $supplierMaterialListing;

    public function __construct(
        SupplierMaterialListingInterface $supplierMaterialListing
    ) {
        parent::__construct($supplierMaterialListing);

        $this->supplierMaterialListing = $supplierMaterialListing;
    }

    /**
     * Build the data required by the supplier listings page.
     */
    public function getSupplierListingPageData(int $userId, ?string $search = null): array
    {
        $supplierProfile = $this->getSupplierProfile($userId);
        $this->supplierMaterialListing->syncListingDecisionNotifications($userId);
        $notifications = $this->supplierMaterialListing->supplierListingNotifications($userId);
        $statusCategoryId = MasterDataCategory::query()
            ->where('key', 'status')
            ->value('id');

        return [
            'supplierProfile' => $supplierProfile,
            'listings' => $this->getSupplierListings($supplierProfile->id, $search),
            'listingNotifications' => $notifications,
            'unreadListingNotificationCount' => $notifications->whereNull('read_at')->count(),
            'categories' => MaterialCategory::query()
                ->where('is_active', true)
                ->orderBy('category_name')
                ->get(),
            'measurementUnits' => MeasurementUnit::query()
                ->where('is_active', true)
                ->orderBy('unit_name')
                ->get(),
            'availabilityStatuses' => MasterDataItem::query()
                ->where('master_data_category_id', $statusCategoryId)
                ->whereIn('key', ['active', 'inactive'])
                ->get(),
            'colors' => Color::query()
                ->where('is_active', true)
                ->orderBy('color_name')
                ->get(),
        ];
    }

    public function markListingNotificationsRead(int $userId): int
    {
        return $this->supplierMaterialListing->markSupplierListingNotificationsRead($userId);
    }

    public function getNotificationPageData(int $userId): array
    {
        $this->supplierMaterialListing->syncRelevantNotifications($userId);
        $notifications = $this->supplierMaterialListing->notificationsForUser($userId);

        return [
            'notifications' => $notifications,
            'unreadCount' => $notifications->whereNull('read_at')->count(),
        ];
    }

    public function getRecentNotificationData(int $userId, int $limit = 3): array
    {
        $this->supplierMaterialListing->syncRelevantNotifications($userId);
        $notifications = $this->supplierMaterialListing->recentNotificationsForUser($userId, $limit);

        return [
            'recentNotifications' => $notifications,
            'unreadNotificationCount' => $this->supplierMaterialListing->unreadNotificationsCount($userId),
        ];
    }

    public function markAllUserNotificationsRead(int $userId): int
    {
        return $this->supplierMaterialListing->markUserNotificationsRead($userId);
    }

    public function markNotificationRead(int $userId, int $notificationId): int
    {
        return $this->supplierMaterialListing->markNotificationRead($userId, $notificationId);
    }

    public function unreadNotificationsCount(int $userId): int
    {
        $this->supplierMaterialListing->syncRelevantNotifications($userId);

        return $this->supplierMaterialListing->unreadNotificationsCount($userId);
    }

    /** Return the supplier profile ID for an authenticated user. */
    public function getSupplierProfileId(int $userId): int
    {
        return (int) $this->getSupplierProfile($userId)->id;
    }

    private function getSupplierProfile(int $userId): SupplierProfile
    {
        $statusCategoryId = MasterDataCategory::query()
            ->where('key', 'status')
            ->value('id');
        $activeStatusId = MasterDataItem::query()
            ->where('master_data_category_id', $statusCategoryId)
            ->where('key', 'active')
            ->value('id');

        abort_unless($activeStatusId, 500, 'Supplier status is not configured.');

        $user = \App\Models\User::query()->findOrFail($userId);

        return SupplierProfile::query()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'supplier_name' => $user->name ?: 'Supplier ' . $user->id,
                'supplier_code' => 'SUP-' . $user->id,
                'supplier_status_id' => $activeStatusId,
            ]
        );
    }

    /**
     * Retrieve supplier listings.
     */
    public function getSupplierListings(int $supplierProfileId, ?string $search = null)
    {
        return $this->supplierMaterialListing
            ->getSupplierListings($supplierProfileId, $search)
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Adapt the base controller's generic create operation to the listing workflow.
     */
    public function create(array $data): Model
    {
        $photos = Arr::pull($data, 'photos', []);
        $supplierProfileId = $this->getSupplierProfileId((int) Auth::id());

        return $this->createListing($supplierProfileId, $data, $photos);
    }

    /**
     * Adapt the base controller's generic update operation to supplier-owned listings.
     */
    public function update(int $id, array $data): Model
    {
        $photos = Arr::pull($data, 'photos', []);
        $supplierProfileId = $this->getSupplierProfileId((int) Auth::id());
        $listing = $this->supplierMaterialListing->findSupplierListing(
            $supplierProfileId,
            $id
        );

        abort_if(!$listing, 404);

        return $this->updateListing(
            $listing,
            $data,
            $photos,
            $data['remove_photo_ids'] ?? []
        );
    }

    /**
     * Adapt the base controller's generic delete operation to supplier-owned listings.
     */
    public function delete(int $id): bool
    {
        $supplierProfileId = $this->getSupplierProfileId((int) Auth::id());
        $listing = $this->supplierMaterialListing->findSupplierListing(
            $supplierProfileId,
            $id
        );

        abort_if(!$listing, 404);

        return $this->deleteListing($listing);
    }

    /**
     * Create a supplier material listing.
     */
    public function createListing(
        int $supplierProfileId,
        array $data,
        array $photos = []
    ): SupplierMaterialListing {
        return DB::transaction(function () use ($supplierProfileId, $data, $photos) {
            // Check duplicate material code for this supplier.
            $alreadyListed = $this->supplierMaterialListing
                ->hasListedMaterialCode(
                    $supplierProfileId,
                    $data['material_code']
                );

            if ($alreadyListed) {
                throw ValidationException::withMessages([
                    'material_code' => 'You have already listed a material with this code.',
                ]);
            }

            // Get or create the shared material catalog record.
            $material = $this->supplierMaterialListing
                ->findOrCreateMaterial($data);

            // Get pending review status.
            $pendingStatusId = $this->supplierMaterialListing
                ->getPendingReviewStatusId();

            // Create supplier-specific listing.
            $listing = $this->supplierMaterialListing->create([
                'supplier_profile_id' => $supplierProfileId,
                'material_catalog_id' => $material->id,
                'unit_price' => $data['unit_price'] ?? null,
                'minimum_order_quantity' => $data['minimum_order_quantity'],
                'availability_status_id' => $data['availability_status_id'],
                'listing_review_status_id' => $pendingStatusId,
                'description' => $data['listing_description'] ?? null,
            ]);

            // Attach colors to this listing.
            $listing->colors()->sync($data['colors'] ?? []);

            // Upload photos.
            foreach ($photos as $photo) {
                $path = $photo->store('materials', 'public');

                $listing->media()->create([
                    'url' => $path,
                    'original_filename' => $photo->getClientOriginalName(),
                    'mime_type' => $photo->getMimeType(),
                    'size' => $photo->getSize(),
                    'uploaded_at' => now(),
                ]);
            }

            return $listing;
        });
    }

    /**
     * Update supplier-specific listing information.
     */
    public function updateListing(
        SupplierMaterialListing $listing,
        array $data,
        array $photos = [],
        array $removePhotoIds = []
    ): SupplierMaterialListing {
        return DB::transaction(function () use ($listing, $data, $photos, $removePhotoIds) {
            // Update only supplier-specific listing information.
            // Do not modify the shared MaterialCatalog record.
            $listing->update([
                'unit_price' => $data['unit_price'] ?? null,
                'minimum_order_quantity' => $data['minimum_order_quantity'] ?? $listing->minimum_order_quantity,
                'availability_status_id' => $data['availability_status_id'],
                'description' => $data['listing_description'] ?? null,
            ]);

            // Update selected colors.
            $listing->colors()->sync($data['colors'] ?? []);

            // Remove selected existing photos.
            $removePhotos = $listing->media()
                ->whereIn('id', $removePhotoIds)
                ->get();

            foreach ($removePhotos as $photo) {
                Storage::disk('public')->delete($photo->url);
                $photo->delete();
            }

            // Upload new photos.
            foreach ($photos as $photo) {
                $path = $photo->store('materials', 'public');

                $listing->media()->create([
                    'url' => $path,
                    'original_filename' => $photo->getClientOriginalName(),
                    'mime_type' => $photo->getMimeType(),
                    'size' => $photo->getSize(),
                    'uploaded_at' => now(),
                ]);
            }

            return $listing;
        });
    }

    /**
     * Delete a supplier listing and its photos.
     */
    public function deleteListing(SupplierMaterialListing $listing): bool
    {
        return DB::transaction(function () use ($listing) {
            foreach ($listing->media as $photo) {
                Storage::disk('public')->delete($photo->url);
                $photo->delete();
            }

            return (bool) $listing->delete();
        });
    }
}
