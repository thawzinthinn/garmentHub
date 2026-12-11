<?php

namespace Tests\Feature;

use App\Contracts\RfqInterface;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RfqSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_owner_can_submit_an_rfq_from_a_marketplace_listing(): void
    {
        $role = Role::create([
            'name' => 'business_owner',
            'guard_name' => 'web',
        ]);
        $role->givePermissionTo(
            Permission::create(['name' => 'view rfqs', 'guard_name' => 'web'])
        );

        $orderStatusId = $this->createStatus('order-status', 'pending');
        $responseStatusId = $this->createStatus('status', 'pending');
        $owner = User::factory()->create(['email_verified_at' => now()]);
        $owner->assignRole($role);

        $unitId = DB::table('measurement_units')->insertGetId([
            'unit_code' => 'YARD-RFQ',
            'unit_name' => 'Yards',
            'unit_symbol' => 'yd',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $materialCategoryId = DB::table('material_categories')->insertGetId([
            'category_code' => 'FABRIC-RFQ',
            'category_name' => 'Fabric',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $materialId = DB::table('material_catalog')->insertGetId([
            'material_category_id' => $materialCategoryId,
            'measurement_unit_id' => $unitId,
            'material_name' => 'Cotton Fabric',
            'material_code' => 'COTTON-RFQ',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $supplierUser = User::factory()->create();
        $supplierId = DB::table('supplier_profiles')->insertGetId([
            'user_id' => $supplierUser->getKey(),
            'supplier_name' => 'Fabric Supplier',
            'supplier_code' => 'SUP-RFQ',
            'supplier_status_id' => $responseStatusId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $listingId = DB::table('supplier_material_listings')->insertGetId([
            'supplier_profile_id' => $supplierId,
            'material_catalog_id' => $materialId,
            'availability_status_id' => $responseStatusId,
            'listing_review_status_id' => $responseStatusId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($owner)
            ->get(route('supplier.marketplace.public'))
            ->assertOk()
            ->assertDontSee('Select a business');

        $deadline = now()->addDays(3)->toDateString();
        $deliveryDate = now()->addDays(10)->toDateString();
        $payload = [
            'quotation_deadline' => $deadline,
            'required_date' => $deliveryDate,
            'delivery_address' => 'No. 12 Factory Road',
            'payment_preference' => 'payment_on_delivery',
            'notes' => 'Please confirm stock.',
            'items' => [[
                'listing_id' => $listingId,
                'requested_quantity' => 25,
                'measurement_unit_id' => $unitId,
                'specifications' => 'Blue cotton',
            ]],
        ];

        $this->actingAs($owner)
            ->postJson(route('rfqs.store'), $payload)
            ->assertCreated()
            ->assertJsonPath('data.rfq_status_id', $orderStatusId)
            ->assertJsonPath('data.items.0.id', $materialId)
            ->assertJsonPath('data.recipients.0.id', $supplierId);

        $this->assertDatabaseHas('rfqs', [
            'business_id' => null,
            'created_by' => $owner->getKey(),
            'rfq_status_id' => $orderStatusId,
            'quotation_deadline' => $deadline . ' 00:00:00',
            'required_date' => $deliveryDate . ' 00:00:00',
            'delivery_address' => 'No. 12 Factory Road',
            'payment_preference' => 'payment_on_delivery',
            'notes' => 'Please confirm stock.',
        ]);
        $this->assertDatabaseHas('rfq_items', [
            'material_catalog_id' => $materialId,
            'requested_quantity' => 25,
            'measurement_unit_id' => $unitId,
            'specifications' => 'Blue cotton',
        ]);
        $this->assertDatabaseHas('rfq_recipients', [
            'supplier_profile_id' => $supplierId,
            'response_status_id' => $responseStatusId,
        ]);

        $otherOwner = User::factory()->create(['email_verified_at' => now()]);
        $otherOwner->assignRole($role);

        $this->actingAs($otherOwner)
            ->postJson(route('rfqs.store'), $payload)
            ->assertCreated();

        $this->assertDatabaseCount('businesses', 0);
        $this->assertDatabaseCount('rfqs', 2);

        $this->actingAs($owner);
        $this->assertSame(1, app(RfqInterface::class)->forCurrentOwner()->count());

        $this->actingAs($otherOwner);
        $this->assertSame(1, app(RfqInterface::class)->forCurrentOwner()->count());
    }

    public function test_guest_cannot_submit_an_rfq(): void
    {
        $this->postJson(route('rfqs.store'), [])
            ->assertUnauthorized();

        $this->assertDatabaseCount('rfqs', 0);
    }

    private function createStatus(string $categoryKey, string $statusKey): int
    {
        $categoryId = DB::table('master_data_categories')->insertGetId([
            'key' => $categoryKey,
            'name' => $categoryKey,
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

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
