<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\AdminDashboardAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BusinessOwnerPurchaseOrdersTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_owner_reports_page_is_removed_from_the_dashboard(): void
    {
        $role = Role::create([
            'name' => 'business_owner',
            'guard_name' => 'web',
        ]);
        $role->givePermissionTo(
            Permission::create(['name' => 'view reports', 'guard_name' => 'web'])
        );

        $owner = User::factory()->create();
        $owner->assignRole($role);

        $roleSlug = AdminDashboardAccess::slugFor($role);
        $session = ['active_role_id' => (int) $role->getKey()];
        $reportsUrl = route('role.module', [
            'roleSlug' => $roleSlug,
            'module' => 'reports',
        ]);

        $this->actingAs($owner)
            ->withSession($session)
            ->get($reportsUrl)
            ->assertNotFound();

        $this->get(route('role.dashboard', ['roleSlug' => $roleSlug]))
            ->assertOk()
            ->assertDontSee('View Reports');
    }

    public function test_business_owner_purchase_orders_are_limited_to_their_own_businesses(): void
    {
        $role = Role::create([
            'name' => 'business_owner',
            'guard_name' => 'web',
        ]);
        $role->givePermissionTo([
            Permission::create(['name' => 'view purchase orders', 'guard_name' => 'web']),
            Permission::create(['name' => 'view rfqs', 'guard_name' => 'web']),
            Permission::create(['name' => 'view reports', 'guard_name' => 'web']),
        ]);

        $statusCategoryId = DB::table('master_data_categories')->insertGetId([
            'key' => 'order-status',
            'name' => 'Order Status',
            'description' => null,
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $statusId = DB::table('master_data_items')->insertGetId([
            'master_data_category_id' => $statusCategoryId,
            'key' => 'pending',
            'value' => 'Pending',
            'label' => 'Pending',
            'description' => null,
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $unitId = DB::table('measurement_units')->insertGetId([
            'unit_code' => 'PCS-TEST',
            'unit_name' => 'Pieces',
            'unit_symbol' => 'pcs',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $materialCategoryId = DB::table('material_categories')->insertGetId([
            'category_code' => 'TEXTILE-TEST',
            'category_name' => 'Textile',
            'description' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $materialId = DB::table('material_catalog')->insertGetId([
            'material_category_id' => $materialCategoryId,
            'measurement_unit_id' => $unitId,
            'material_name' => 'Test Fabric',
            'material_code' => 'FABRIC-TEST',
            'description' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $owner = User::factory()->create();
        $owner->assignRole($role);
        $otherOwner = User::factory()->create();
        $this->createPurchaseOrder($owner, $statusId, $materialId, $unitId, 'OWNER-001');
        $this->createPurchaseOrder($otherOwner, $statusId, $materialId, $unitId, 'OTHER-001');

        $roleSlug = AdminDashboardAccess::slugFor($role);
        $session = ['active_role_id' => (int) $role->getKey()];
        $purchaseOrdersUrl = route('role.module', [
            'roleSlug' => $roleSlug,
            'module' => 'purchase-orders',
        ]);

        $this->actingAs($owner)
            ->withSession($session)
            ->get($purchaseOrdersUrl)
            ->assertOk()
            ->assertSee('PO-OWNER-001')
            ->assertSee('Owner One Garments')
            ->assertDontSee('PO-OTHER-001')
            ->assertDontSee('Other Owner Garments');

        $this->get(route('role.dashboard', ['roleSlug' => $roleSlug]))
            ->assertOk()
            ->assertSee('href="'.$purchaseOrdersUrl.'"', false)
            ->assertSee('PO-OWNER-001')
            ->assertDontSee('PO-OTHER-001')
            ->assertDontSee('Other Owner Garments');
    }

    private function createPurchaseOrder(
        User $owner,
        int $statusId,
        int $materialId,
        int $unitId,
        string $suffix
    ): void {
        $timestamp = now();
        $businessId = DB::table('businesses')->insertGetId([
            'owner_user_id' => $owner->getKey(),
            'business_name' => $suffix === 'OWNER-001' ? 'Owner One Garments' : 'Other Owner Garments',
            'business_code' => "BUS-{$suffix}",
            'business_email' => null,
            'business_phone' => null,
            'business_status_id' => $statusId,
            'description' => null,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        $supplierUser = User::factory()->create();
        $supplierId = DB::table('supplier_profiles')->insertGetId([
            'user_id' => $supplierUser->getKey(),
            'supplier_name' => "Supplier {$suffix}",
            'supplier_code' => "SUP-{$suffix}",
            'description' => null,
            'supplier_status_id' => $statusId,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        $rfqId = DB::table('rfqs')->insertGetId([
            'business_id' => $businessId,
            'rfq_number' => "RFQ-{$suffix}",
            'created_by' => $owner->getKey(),
            'rfq_status_id' => $statusId,
            'request_date' => $timestamp,
            'required_date' => null,
            'notes' => null,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
        DB::table('rfq_items')->insert([
            'rfq_id' => $rfqId,
            'material_catalog_id' => $materialId,
            'requested_quantity' => 10,
            'measurement_unit_id' => $unitId,
            'specifications' => null,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
        $recipientId = DB::table('rfq_recipients')->insertGetId([
            'rfq_id' => $rfqId,
            'supplier_profile_id' => $supplierId,
            'response_status_id' => $statusId,
            'sent_at' => $timestamp,
            'responded_at' => $timestamp,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
        $quotationId = DB::table('quotations')->insertGetId([
            'rfq_recipient_id' => $recipientId,
            'quotation_number' => "QUO-{$suffix}",
            'quotation_status_id' => $statusId,
            'valid_until' => null,
            'notes' => null,
            'submitted_at' => $timestamp,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        DB::table('purchase_orders')->insert([
            'business_id' => $businessId,
            'supplier_profile_id' => $supplierId,
            'quotation_id' => $quotationId,
            'po_number' => "PO-{$suffix}",
            'order_status_id' => $statusId,
            'order_date' => $timestamp->toDateString(),
            'expected_delivery_date' => null,
            'total_amount' => 125000,
            'notes' => null,
            'created_by' => $owner->getKey(),
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
    }
}
