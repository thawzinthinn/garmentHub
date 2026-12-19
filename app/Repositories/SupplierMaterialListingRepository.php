<?php

namespace App\Repositories;

use App\Contracts\SupplierMaterialListingInterface;
use App\Models\MaterialCatalog;
use App\Models\SupplierMaterialListing;
use App\Models\MasterDataCategory;
use App\Models\MasterDataItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SupplierMaterialListingRepository extends BaseRepository implements SupplierMaterialListingInterface
{
    public function __construct()
    {
        parent::__construct('SupplierMaterialListing');
    }

    /**
     * Retrieve listings belonging to a supplier.
     */
    public function getSupplierListings(int $supplierProfileId, ?string $search = null): Builder
    {
        $query = $this->query()
            ->with([
                'supplierProfile.user.media',
                'material.category',
                'material.measurementUnit',
                'reviewStatus',
                'colors',
                'media',
            ])
            ->where('supplier_profile_id', $supplierProfileId)
            ->latest();

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $query->whereHas('material', function ($materialQuery) use ($term) {
                $materialQuery->where('material_name', 'like', "%{$term}%")
                    ->orWhere('material_code', 'like', "%{$term}%");
            });
        }

        return $query;
    }

    /**
     * Check whether this supplier already listed a material code.
     */
    public function hasListedMaterialCode(
        int $supplierProfileId,
        string $materialCode
    ): bool {
        return $this->query()
            ->where('supplier_profile_id', $supplierProfileId)
            ->whereHas('material', function ($query) use ($materialCode) {
                $query->where('material_code', $materialCode);
            })
            ->exists();
    }

    /**
     * Find an existing shared catalog material or create one.
     */
    public function findOrCreateMaterial(array $data): MaterialCatalog
    {
        return MaterialCatalog::firstOrCreate(
            ['material_code' => $data['material_code']],
            [
                'material_category_id' => $data['material_category_id'],
                'measurement_unit_id' => $data['measurement_unit_id'],
                'material_name' => $data['material_name'],
                'description' => $data['material_description'] ?? null,
            ]
        );
    }

    /**
     * Retrieve the pending listing review status ID.
     */
    public function getPendingReviewStatusId(): int
    {
        $categoryId = MasterDataCategory::query()
            ->where('key', 'status')
            ->value('id');

        if (!$categoryId) {
            throw new \RuntimeException(
                'Master data category "status" is not configured.'
            );
        }

        $pendingStatusId = MasterDataItem::query()
            ->where('master_data_category_id', $categoryId)
            ->where('key', 'pending')
            ->where('is_active', true)
            ->value('id');

        if (!$pendingStatusId) {
            throw new \RuntimeException(
                'Pending listing review status is not configured.'
            );
        }

        return (int) $pendingStatusId;
    }

    /**
     * Find a listing belonging to a specific supplier.
     */
    public function findSupplierListing(
        int $supplierProfileId,
        int $listingId
    ): ?SupplierMaterialListing {
        return $this->query()
            ->where('supplier_profile_id', $supplierProfileId)
            ->find($listingId);
    }

    public function supplierListingNotifications(int $userId): Collection
    {
        return DB::table('notifications')
            ->where('user_id', $userId)
            ->where('related_type', 'supplier_material_listing')
            ->latest('created_at')
            ->limit(30)
            ->get(['id', 'title', 'message', 'read_at', 'created_at', 'related_id']);
    }

    public function syncListingDecisionNotifications(int $userId): void
    {
        $decisions = DB::table('supplier_material_listings as listings')
            ->join('supplier_profiles as suppliers', 'suppliers.id', '=', 'listings.supplier_profile_id')
            ->join('material_catalog as materials', 'materials.id', '=', 'listings.material_catalog_id')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'listings.listing_review_status_id')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->where('suppliers.user_id', $userId)
            ->where('categories.key', 'status')
            ->whereIn('statuses.key', ['approved', 'rejected'])
            ->whereNotNull('listings.reviewed_at')
            ->whereNotExists(function ($query) use ($userId) {
                $query->selectRaw('1')
                    ->from('notifications')
                    ->where('notifications.user_id', $userId)
                    ->where('notifications.related_type', 'supplier_material_listing')
                    ->whereColumn('notifications.related_id', 'listings.id');
            })
            ->get([
                'listings.id', 'listings.rejection_reason', 'listings.reviewed_at',
                'materials.material_name', 'statuses.id as notification_type_id', 'statuses.key as decision',
            ]);

        foreach ($decisions as $decision) {
            $approved = $decision->decision === 'approved';
            $message = $approved
                ? "Your material listing \"{$decision->material_name}\" was approved and is available in the marketplace."
                : "Your material listing \"{$decision->material_name}\" was rejected. Reason: " . ($decision->rejection_reason ?: 'No reason was provided.');

            DB::table('notifications')->insert([
                'user_id' => $userId,
                'notification_type_id' => $decision->notification_type_id,
                'title' => $approved ? 'Material listing approved' : 'Material listing rejected',
                'message' => $message,
                'related_type' => 'supplier_material_listing',
                'related_id' => $decision->id,
                'created_at' => $decision->reviewed_at,
            ]);
        }
    }

    public function markSupplierListingNotificationsRead(int $userId): int
    {
        return DB::table('notifications')
            ->where('user_id', $userId)
            ->where('related_type', 'supplier_material_listing')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function syncSupplierWorkflowNotifications(int $userId): void
    {
        $supplierProfileId = DB::table('supplier_profiles')->where('user_id', $userId)->value('id');
        if (!$supplierProfileId) {
            return;
        }

        $statusTypeId = DB::table('master_data_items as statuses')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->where('categories.key', 'status')->where('statuses.key', 'pending')->value('statuses.id');
        $paidTypeId = DB::table('master_data_items as statuses')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->where('categories.key', 'payment-status')->where('statuses.key', 'paid')->value('statuses.id');
        $pendingPaymentTypeId = DB::table('master_data_items as statuses')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->where('categories.key', 'payment-status')->where('statuses.key', 'pending')->value('statuses.id');

        if ($statusTypeId) {
            $this->syncMaterialRequestNotifications($userId, (int) $supplierProfileId, (int) $statusTypeId);
            $this->syncDamageReportNotifications($userId, (int) $supplierProfileId, (int) $statusTypeId);
        }

        if ($pendingPaymentTypeId) {
            $this->syncPaymentReceivedNotifications($userId, (int) $supplierProfileId, (int) $pendingPaymentTypeId);
        }

        if ($paidTypeId) {
            $this->syncPaymentConfirmationNotifications($userId, (int) $supplierProfileId, (int) $paidTypeId);
        }
    }

    public function syncRelevantNotifications(int $userId): void
    {
        if (DB::table('supplier_profiles')->where('user_id', $userId)->exists()) {
            $this->syncListingDecisionNotifications($userId);
            $this->syncSupplierWorkflowNotifications($userId);
        }

        $this->syncBusinessOwnerNotifications($userId);
        $this->syncEmployerNotifications($userId);
    }

    private function syncEmployerNotifications(int $employeeId): void
    {
        $typeId = DB::table('master_data_items as statuses')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->where('categories.key', 'status')->where('statuses.key', 'pending')->value('statuses.id');
        if (!$typeId) {
            return;
        }

        $this->syncAssignedProductionPlans($employeeId, (int) $typeId);
        $this->syncEmployeeGoodsReceiving($employeeId, (int) $typeId);
        $this->syncEmployeeReplacementDeliveries($employeeId, (int) $typeId);
    }

    private function syncAssignedProductionPlans(int $employeeId, int $typeId): void
    {
        $plans = DB::table('assigned_production_plans as plans')
            ->leftJoin('users as owners', 'owners.id', '=', 'plans.business_owner_id')
            ->where('plans.employee_id', $employeeId)
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('notifications')
                ->where('notifications.user_id', $employeeId)
                ->where('notifications.related_type', 'employer_production_plan')
                ->whereColumn('notifications.related_id', 'plans.id'))
            ->get([
                'plans.id', 'plans.plan_number', 'plans.product_name', 'plans.quantity',
                'plans.start_date', 'plans.expected_completion_date', 'plans.priority', 'plans.created_at',
                'owners.first_name as owner_first_name', 'owners.middle_name as owner_middle_name', 'owners.last_name as owner_last_name',
            ]);

        foreach ($plans as $plan) {
            $ownerName = trim(implode(' ', array_filter([$plan->owner_first_name, $plan->owner_middle_name, $plan->owner_last_name]))) ?: 'Your business owner';
            DB::table('notifications')->insert([
                'user_id' => $employeeId,
                'notification_type_id' => $typeId,
                'title' => 'New production plan assigned',
                'message' => $ownerName . ' assigned you ' . $plan->quantity . ' units of ' . $plan->product_name . ' (' . $plan->plan_number . '), starting ' . $plan->start_date . ' and due ' . $plan->expected_completion_date . '.',
                'related_type' => 'employer_production_plan',
                'related_id' => $plan->id,
                'created_at' => $plan->created_at,
            ]);
        }
    }

    private function syncEmployeeGoodsReceiving(int $employeeId, int $typeId): void
    {
        $transfers = DB::table('quotations')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'rfqs.business_id')
            ->where('quotations.supplier_transfer_status', 'transferred')
            ->whereNotNull('quotations.supplier_transferred_at')
            ->whereNull('quotations.business_received_at')
            ->whereExists(function ($query) use ($employeeId): void {
                $query->selectRaw('1')
                    ->from('business_access_requests as access_requests')
                    ->join('master_data_items as statuses', 'statuses.id', '=', 'access_requests.request_status_id')
                    ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
                    ->where('access_requests.user_id', $employeeId)
                    ->where('categories.key', 'status')->where('statuses.key', 'approved')
                    ->where(function ($membership): void {
                        $membership->whereColumn('access_requests.business_id', 'rfqs.business_id')
                            ->orWhereColumn('access_requests.business_owner_id', 'businesses.owner_user_id')
                            ->orWhereColumn('access_requests.business_owner_id', 'rfqs.created_by');
                    });
            })
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('notifications')
                ->where('notifications.user_id', $employeeId)
                ->where('notifications.related_type', 'employer_goods_receiving')
                ->whereColumn('notifications.related_id', 'quotations.id'))
            ->get([
                'quotations.id', 'quotations.supplier_transferred_at', 'rfqs.rfq_number',
                'businesses.business_name',
            ]);

        foreach ($transfers as $transfer) {
            DB::table('notifications')->insert([
                'user_id' => $employeeId,
                'notification_type_id' => $typeId,
                'title' => 'Goods ready to receive',
                'message' => 'A supplier transferred materials for ' . $transfer->rfq_number . ' (' . ($transfer->business_name ?: 'your business') . '). Record the goods receipt when they arrive.',
                'related_type' => 'employer_goods_receiving',
                'related_id' => $transfer->id,
                'created_at' => $transfer->supplier_transferred_at,
            ]);
        }
    }

    private function syncEmployeeReplacementDeliveries(int $employeeId, int $typeId): void
    {
        $deliveries = DB::table('rfq_damage_replacement_deliveries as deliveries')
            ->join('rfq_goods_receipts as receipts', 'receipts.id', '=', 'deliveries.goods_receipt_id')
            ->join('quotations', 'quotations.id', '=', 'receipts.quotation_id')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'rfqs.business_id')
            ->leftJoin('supplier_profiles as suppliers', 'suppliers.id', '=', 'deliveries.supplier_profile_id')
            ->where('deliveries.status', 'transferred')
            ->where(function ($scope) use ($employeeId): void {
                $scope->where('receipts.received_by', $employeeId)
                    ->orWhereExists(function ($query) use ($employeeId): void {
                        $query->selectRaw('1')
                            ->from('business_access_requests as access_requests')
                            ->join('master_data_items as statuses', 'statuses.id', '=', 'access_requests.request_status_id')
                            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
                            ->where('access_requests.user_id', $employeeId)
                            ->where('categories.key', 'status')->where('statuses.key', 'approved')
                            ->where(function ($membership): void {
                                $membership->whereColumn('access_requests.business_id', 'rfqs.business_id')
                                    ->orWhereColumn('access_requests.business_owner_id', 'businesses.owner_user_id')
                                    ->orWhereColumn('access_requests.business_owner_id', 'rfqs.created_by');
                            });
                    });
            })
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('notifications')
                ->where('notifications.user_id', $employeeId)
                ->where('notifications.related_type', 'employer_replacement_delivery')
                ->whereColumn('notifications.related_id', 'deliveries.id'))
            ->get([
                'deliveries.id', 'deliveries.reference', 'deliveries.transferred_at', 'deliveries.shipped_at',
                'rfqs.rfq_number', 'suppliers.supplier_name',
            ]);

        foreach ($deliveries as $delivery) {
            DB::table('notifications')->insert([
                'user_id' => $employeeId,
                'notification_type_id' => $typeId,
                'title' => 'Replacement delivery ready to receive',
                'message' => ($delivery->supplier_name ?: 'A supplier') . ' sent replacement materials for ' . $delivery->rfq_number . ' (' . $delivery->reference . ').',
                'related_type' => 'employer_replacement_delivery',
                'related_id' => $delivery->id,
                'created_at' => $delivery->transferred_at ?: $delivery->shipped_at,
            ]);
        }
    }

    private function syncBusinessOwnerNotifications(int $userId): void
    {
        $pendingStatusId = DB::table('master_data_items as statuses')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->where('categories.key', 'status')->where('statuses.key', 'pending')->value('statuses.id');
        if (!$pendingStatusId) {
            return;
        }

        $this->syncBusinessRfqResponses($userId, (int) $pendingStatusId);
        $this->syncBusinessRfqDeclines($userId, (int) $pendingStatusId);
        $this->syncEmployeeJoinRequests($userId, (int) $pendingStatusId);
        $this->syncBusinessMaterialRequests($userId, (int) $pendingStatusId);
        $this->syncGoodsReceipts($userId, (int) $pendingStatusId);
    }

    private function syncBusinessRfqResponses(int $userId, int $typeId): void
    {
        $responses = DB::table('quotations as quotations')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'rfqs.business_id')
            ->leftJoin('supplier_profiles as suppliers', 'suppliers.id', '=', 'recipients.supplier_profile_id')
            ->where(fn ($query) => $query->where('rfqs.created_by', $userId)->orWhere('businesses.owner_user_id', $userId))
            ->whereNotNull('quotations.submitted_at')
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('notifications')
                ->where('notifications.user_id', $userId)
                ->where('notifications.related_type', 'business_rfq_response')
                ->whereColumn('notifications.related_id', 'quotations.id'))
            ->get(['quotations.id', 'quotations.submitted_at', 'rfqs.rfq_number', 'suppliers.supplier_name']);

        foreach ($responses as $response) {
            DB::table('notifications')->insert([
                'user_id' => $userId,
                'notification_type_id' => $typeId,
                'title' => 'Supplier responded to your RFQ',
                'message' => ($response->supplier_name ?: 'A supplier') . ' submitted a quotation for ' . $response->rfq_number . '.',
                'related_type' => 'business_rfq_response',
                'related_id' => $response->id,
                'created_at' => $response->submitted_at,
            ]);
        }
    }

    private function syncBusinessRfqDeclines(int $userId, int $typeId): void
    {
        $declines = DB::table('rfq_recipients as recipients')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'recipients.response_status_id')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'rfqs.business_id')
            ->leftJoin('supplier_profiles as suppliers', 'suppliers.id', '=', 'recipients.supplier_profile_id')
            ->where(fn ($query) => $query->where('rfqs.created_by', $userId)->orWhere('businesses.owner_user_id', $userId))
            ->where('categories.key', 'status')->where('statuses.key', 'rejected')
            ->whereNotNull('recipients.responded_at')
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('quotations')
                ->whereColumn('quotations.rfq_recipient_id', 'recipients.id'))
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('notifications')
                ->where('notifications.user_id', $userId)
                ->where('notifications.related_type', 'business_rfq_decline')
                ->whereColumn('notifications.related_id', 'recipients.id'))
            ->get(['recipients.id', 'recipients.responded_at', 'recipients.response_notes', 'rfqs.rfq_number', 'suppliers.supplier_name']);

        foreach ($declines as $decline) {
            DB::table('notifications')->insert([
                'user_id' => $userId,
                'notification_type_id' => $typeId,
                'title' => 'Supplier declined your RFQ',
                'message' => ($decline->supplier_name ?: 'A supplier') . ' declined ' . $decline->rfq_number . '.' . ($decline->response_notes ? ' Note: ' . $decline->response_notes : ''),
                'related_type' => 'business_rfq_decline',
                'related_id' => $decline->id,
                'created_at' => $decline->responded_at,
            ]);
        }
    }

    private function syncEmployeeJoinRequests(int $userId, int $typeId): void
    {
        $requests = DB::table('business_access_requests as requests')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'requests.request_status_id')
            ->join('master_data_categories as status_categories', 'status_categories.id', '=', 'statuses.master_data_category_id')
            ->join('master_data_items as request_types', 'request_types.id', '=', 'requests.request_type_id')
            ->join('master_data_categories as request_categories', 'request_categories.id', '=', 'request_types.master_data_category_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'requests.business_id')
            ->leftJoin('users', 'users.id', '=', 'requests.user_id')
            ->leftJoin('roles', 'roles.id', '=', 'requests.requested_business_role_id')
            ->where(fn ($query) => $query->where('requests.business_owner_id', $userId)->orWhere('businesses.owner_user_id', $userId))
            ->where('status_categories.key', 'status')->where('statuses.key', 'pending')
            ->where('request_categories.key', 'business-access-request-type')->where('request_types.key', 'join-business')
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('notifications')
                ->where('notifications.user_id', $userId)
                ->where('notifications.related_type', 'business_employee_join_request')
                ->whereColumn('notifications.related_id', 'requests.id'))
            ->get(['requests.id', 'requests.created_at', 'users.first_name', 'users.middle_name', 'users.last_name', 'roles.name as requested_role']);

        foreach ($requests as $request) {
            $employeeName = trim(implode(' ', array_filter([$request->first_name, $request->middle_name, $request->last_name]))) ?: 'An employee';
            DB::table('notifications')->insert([
                'user_id' => $userId,
                'notification_type_id' => $typeId,
                'title' => 'Employee join request',
                'message' => $employeeName . ' requested to join your business' . ($request->requested_role ? ' as ' . $request->requested_role : '') . '.',
                'related_type' => 'business_employee_join_request',
                'related_id' => $request->id,
                'created_at' => $request->created_at,
            ]);
        }
    }

    private function syncBusinessMaterialRequests(int $userId, int $typeId): void
    {
        $requests = DB::table('low_stock_material_requests as requests')
            ->join('raw_materials as materials', 'materials.id', '=', 'requests.raw_material_id')
            ->leftJoin('users as employees', 'employees.id', '=', 'requests.employee_id')
            ->where('requests.business_owner_id', $userId)
            ->where('requests.status', 'pending')
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('notifications')
                ->where('notifications.user_id', $userId)
                ->where('notifications.related_type', 'business_material_request')
                ->whereColumn('notifications.related_id', 'requests.id'))
            ->get(['requests.id', 'requests.created_at', 'requests.requested_quantity', 'materials.material_name', 'employees.first_name', 'employees.middle_name', 'employees.last_name']);

        foreach ($requests as $request) {
            $employeeName = trim(implode(' ', array_filter([$request->first_name, $request->middle_name, $request->last_name]))) ?: 'An employee';
            DB::table('notifications')->insert([
                'user_id' => $userId,
                'notification_type_id' => $typeId,
                'title' => 'Material request needs review',
                'message' => $employeeName . ' requested ' . number_format((float) $request->requested_quantity, 3) . ' units of ' . $request->material_name . '.',
                'related_type' => 'business_material_request',
                'related_id' => $request->id,
                'created_at' => $request->created_at,
            ]);
        }
    }

    private function syncGoodsReceipts(int $userId, int $typeId): void
    {
        $receipts = DB::table('rfq_goods_receipts as receipts')
            ->join('quotations', 'quotations.id', '=', 'receipts.quotation_id')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('users as receivers', 'receivers.id', '=', 'receipts.received_by')
            ->where('receipts.business_owner_id', $userId)
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('notifications')
                ->where('notifications.user_id', $userId)
                ->where('notifications.related_type', 'business_goods_receipt')
                ->whereColumn('notifications.related_id', 'receipts.id'))
            ->get(['receipts.id', 'receipts.received_at', 'receipts.decision', 'rfqs.rfq_number', 'receivers.first_name', 'receivers.middle_name', 'receivers.last_name']);

        foreach ($receipts as $receipt) {
            $receiverName = trim(implode(' ', array_filter([$receipt->first_name, $receipt->middle_name, $receipt->last_name]))) ?: 'Your team';
            DB::table('notifications')->insert([
                'user_id' => $userId,
                'notification_type_id' => $typeId,
                'title' => 'Goods receipt recorded',
                'message' => $receiverName . ' recorded goods receiving for ' . $receipt->rfq_number . ' (' . str_replace('_', ' ', $receipt->decision) . ').',
                'related_type' => 'business_goods_receipt',
                'related_id' => $receipt->id,
                'created_at' => $receipt->received_at,
            ]);
        }
    }

    public function notificationsForUser(int $userId): Collection
    {
        return DB::table('notifications')
            ->where('user_id', $userId)
            ->latest('created_at')
            ->latest('id')
            ->get(['id', 'title', 'message', 'related_type', 'related_id', 'read_at', 'created_at']);
    }

    public function recentNotificationsForUser(int $userId, int $limit = 3): Collection
    {
        return DB::table('notifications')
            ->where('user_id', $userId)
            ->latest('created_at')
            ->latest('id')
            ->limit($limit)
            ->get(['id', 'title', 'message', 'related_type', 'related_id', 'read_at', 'created_at']);
    }

    public function markUserNotificationsRead(int $userId): int
    {
        return DB::table('notifications')
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function markNotificationRead(int $userId, int $notificationId): int
    {
        return DB::table('notifications')
            ->where('id', $notificationId)
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function unreadNotificationsCount(int $userId): int
    {
        return DB::table('notifications')
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->count();
    }

    private function syncMaterialRequestNotifications(int $userId, int $supplierProfileId, int $typeId): void
    {
        $requests = DB::table('rfq_recipients as recipients')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'rfqs.business_id')
            ->where('recipients.supplier_profile_id', $supplierProfileId)
            ->whereNotNull('recipients.sent_at')
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('notifications')
                ->where('notifications.user_id', $userId)
                ->where('notifications.related_type', 'supplier_material_request')
                ->whereColumn('notifications.related_id', 'recipients.id'))
            ->get(['recipients.id', 'recipients.sent_at', 'rfqs.rfq_number', 'businesses.business_name']);

        foreach ($requests as $request) {
            DB::table('notifications')->insert([
                'user_id' => $userId,
                'notification_type_id' => $typeId,
                'title' => 'New material request',
                'message' => 'A material request ' . $request->rfq_number . ' was sent to you by ' . ($request->business_name ?: 'a business owner') . '.',
                'related_type' => 'supplier_material_request',
                'related_id' => $request->id,
                'created_at' => $request->sent_at,
            ]);
        }
    }

    private function syncDamageReportNotifications(int $userId, int $supplierProfileId, int $typeId): void
    {
        $reports = DB::table('rfq_goods_receipts as receipts')
            ->join('quotations', 'quotations.id', '=', 'receipts.quotation_id')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'rfqs.business_id')
            ->where('recipients.supplier_profile_id', $supplierProfileId)
            ->whereNotNull('receipts.damage_reviewed_at')
            ->whereExists(fn ($query) => $query->selectRaw('1')->from('rfq_goods_receipt_items as rejected')
                ->whereColumn('rejected.goods_receipt_id', 'receipts.id')->where('rejected.rejected_quantity', '>', 0))
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('notifications')
                ->where('notifications.user_id', $userId)
                ->where('notifications.related_type', 'supplier_damage_report')
                ->whereColumn('notifications.related_id', 'receipts.id'))
            ->get(['receipts.id', 'receipts.damage_reviewed_at', 'receipts.damage_review_note', 'rfqs.rfq_number', 'businesses.business_name']);

        foreach ($reports as $report) {
            DB::table('notifications')->insert([
                'user_id' => $userId,
                'notification_type_id' => $typeId,
                'title' => 'Damage report needs your attention',
                'message' => 'The business owner reported damaged materials for ' . $report->rfq_number . ' (' . ($report->business_name ?: 'business owner') . ').' . ($report->damage_review_note ? ' Note: ' . $report->damage_review_note : ''),
                'related_type' => 'supplier_damage_report',
                'related_id' => $report->id,
                'created_at' => $report->damage_reviewed_at,
            ]);
        }
    }

    private function syncPaymentConfirmationNotifications(int $userId, int $supplierProfileId, int $typeId): void
    {
        $payments = DB::table('rfq_payment_transactions as payments')
            ->join('rfqs', 'rfqs.id', '=', 'payments.rfq_id')
            ->where('payments.supplier_profile_id', $supplierProfileId)
            ->where('payments.status', 'paid')
            ->whereNotNull('payments.reviewed_at')
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('notifications')
                ->where('notifications.user_id', $userId)
                ->where('notifications.related_type', 'supplier_payment_confirmation')
                ->whereColumn('notifications.related_id', 'payments.id'))
            ->get(['payments.id', 'payments.amount', 'payments.reviewed_at', 'rfqs.rfq_number']);

        foreach ($payments as $payment) {
            DB::table('notifications')->insert([
                'user_id' => $userId,
                'notification_type_id' => $typeId,
                'title' => 'Payment confirmed',
                'message' => 'A payment of MMK ' . number_format((float) $payment->amount, 2) . ' for ' . $payment->rfq_number . ' was confirmed.',
                'related_type' => 'supplier_payment_confirmation',
                'related_id' => $payment->id,
                'created_at' => $payment->reviewed_at,
            ]);
        }
    }

    private function syncPaymentReceivedNotifications(int $userId, int $supplierProfileId, int $typeId): void
    {
        $payments = DB::table('rfq_payment_transactions as payments')
            ->join('rfqs', 'rfqs.id', '=', 'payments.rfq_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'rfqs.business_id')
            ->where('payments.supplier_profile_id', $supplierProfileId)
            ->where('payments.status', 'pending')
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('notifications')
                ->where('notifications.user_id', $userId)
                ->where('notifications.related_type', 'supplier_payment_received')
                ->whereColumn('notifications.related_id', 'payments.id'))
            ->get([
                'payments.id',
                'payments.amount',
                'payments.created_at',
                'rfqs.rfq_number',
                'businesses.business_name',
            ]);

        foreach ($payments as $payment) {
            DB::table('notifications')->insert([
                'user_id' => $userId,
                'notification_type_id' => $typeId,
                'title' => 'Payment received - verification required',
                'message' => 'A payment of MMK ' . number_format((float) $payment->amount, 2)
                    . ' for ' . $payment->rfq_number . ' was submitted by '
                    . ($payment->business_name ?: 'the business owner')
                    . ' and is awaiting your verification.',
                'related_type' => 'supplier_payment_received',
                'related_id' => $payment->id,
                'created_at' => $payment->created_at,
            ]);
        }
    }
}
