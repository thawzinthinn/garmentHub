<?php

namespace Tests\Feature;

use App\Models\User;
use App\Repositories\SupplierMaterialListingRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SupplierPaymentNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_business_payment_notifies_supplier_once_and_confirmation_remains_separate(): void
    {
        $statusId = $this->createStatus('status', 'pending');
        $pendingPaymentTypeId = $this->createStatus('payment-status', 'pending');
        $paidPaymentTypeId = $this->createStatus('payment-status', 'paid');

        $businessOwner = User::factory()->create();
        $supplier = User::factory()->create();
        $businessId = DB::table('businesses')->insertGetId([
            'owner_user_id' => $businessOwner->getKey(),
            'business_name' => 'Test Garment Factory',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $supplierProfileId = DB::table('supplier_profiles')->insertGetId([
            'user_id' => $supplier->getKey(),
            'supplier_name' => 'Test Supplier',
            'supplier_code' => 'TEST-SUPPLIER',
            'supplier_status_id' => $statusId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $rfqId = DB::table('rfqs')->insertGetId([
            'business_id' => $businessId,
            'rfq_number' => 'RFQ-TEST-001',
            'created_by' => $businessOwner->getKey(),
            'rfq_status_id' => $statusId,
            'request_date' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $recipientId = DB::table('rfq_recipients')->insertGetId([
            'rfq_id' => $rfqId,
            'supplier_profile_id' => $supplierProfileId,
            'response_status_id' => $statusId,
            'sent_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $quotationId = DB::table('quotations')->insertGetId([
            'rfq_recipient_id' => $recipientId,
            'quotation_number' => 'QUOTE-TEST-001',
            'quotation_status_id' => $statusId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $paymentId = DB::table('rfq_payment_transactions')->insertGetId([
            'rfq_id' => $rfqId,
            'quotation_id' => $quotationId,
            'supplier_profile_id' => $supplierProfileId,
            'created_by' => $businessOwner->getKey(),
            'amount' => 125000,
            'payment_method' => 'Bank Transfer',
            'paid_at' => now()->toDateString(),
            'screenshot_path' => 'payment-proofs/test.png',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $repository = app(SupplierMaterialListingRepository::class);
        $repository->syncSupplierWorkflowNotifications((int) $supplier->getKey());
        $repository->syncSupplierWorkflowNotifications((int) $supplier->getKey());

        $this->assertDatabaseHas('notifications', [
            'user_id' => $supplier->getKey(),
            'notification_type_id' => $pendingPaymentTypeId,
            'title' => 'Payment received - verification required',
            'related_type' => 'supplier_payment_received',
            'related_id' => $paymentId,
        ]);
        $this->assertSame(
            1,
            DB::table('notifications')
                ->where('user_id', $supplier->getKey())
                ->where('related_type', 'supplier_payment_received')
                ->where('related_id', $paymentId)
                ->count()
        );

        DB::table('rfq_payment_transactions')->where('id', $paymentId)->update([
            'status' => 'paid',
            'reviewed_at' => now(),
        ]);
        $repository->syncSupplierWorkflowNotifications((int) $supplier->getKey());

        $this->assertDatabaseHas('notifications', [
            'user_id' => $supplier->getKey(),
            'notification_type_id' => $paidPaymentTypeId,
            'title' => 'Payment confirmed',
            'related_type' => 'supplier_payment_confirmation',
            'related_id' => $paymentId,
        ]);
    }

    private function createStatus(string $categoryKey, string $statusKey): int
    {
        $categoryId = DB::table('master_data_categories')->where('key', $categoryKey)->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('master_data_categories')->insertGetId([
                'key' => $categoryKey,
                'name' => $categoryKey,
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $existingStatusId = DB::table('master_data_items')
            ->where('master_data_category_id', $categoryId)
            ->where('key', $statusKey)
            ->value('id');
        if ($existingStatusId) {
            return (int) $existingStatusId;
        }

        return DB::table('master_data_items')->insertGetId([
            'master_data_category_id' => $categoryId,
            'key' => $statusKey,
            'value' => ucfirst($statusKey),
            'label' => ucfirst($statusKey),
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
