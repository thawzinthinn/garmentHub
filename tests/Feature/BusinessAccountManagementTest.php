<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\SupplierMaterialListing;
use App\Models\User;
use App\Support\AdminDashboardAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BusinessAccountManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_platform_admin_can_view_supplier_account_management_page(): void
    {
        [$admin, $role] = $this->createPlatformAdmin();
        $roleSlug = AdminDashboardAccess::slugFor($role);

        $this->actingAs($admin)
            ->withSession(['active_role_id' => (int) $role->getKey()])
            ->get(route('role.module', [
                'roleSlug' => $roleSlug,
                'module' => 'platform-supplier-management',
            ]))
            ->assertOk()
            ->assertSee('Supplier account management')
            ->assertSee('Supplier directory')
            ->assertSee('No supplier profiles have been created yet.');
    }

    public function test_platform_admin_can_open_marketplace_monitoring_and_reports_from_the_sidebar(): void
    {
        [$admin, $role] = $this->createPlatformAdmin();
        $roleSlug = AdminDashboardAccess::slugFor($role);
        $marketplaceUrl = route('role.module', [
            'roleSlug' => $roleSlug,
            'module' => 'marketplace-monitoring',
        ]);
        $reportsUrl = route('role.module', [
            'roleSlug' => $roleSlug,
            'module' => 'reports-activity-logs',
        ]);

        $this->actingAs($admin)
            ->withSession(['active_role_id' => (int) $role->getKey()])
            ->get(route('role.dashboard', ['roleSlug' => $roleSlug]))
            ->assertOk()
            ->assertSee('href="'.$marketplaceUrl.'"', false)
            ->assertSee('href="'.$reportsUrl.'"', false);

        $this->get($marketplaceUrl)
            ->assertOk()
            ->assertSee('Marketplace monitoring')
            ->assertSee('Listing review status')
            ->assertSee('No marketplace listings yet');

        $this->get($reportsUrl)
            ->assertOk()
            ->assertSee('Reports & analytics')
            ->assertSee('Platform activity')
            ->assertSee('Recent platform notifications')
            ->assertSee('No notifications recorded');
    }

    public function test_marketplace_monitoring_displays_material_listing_photos(): void
    {
        [$admin, $role] = $this->createPlatformAdmin();
        $statusId = $this->createStatus('status', 'pending');
        $unitId = DB::table('measurement_units')->insertGetId([
            'unit_code' => 'YARD-PHOTO',
            'unit_name' => 'Yards',
            'unit_symbol' => 'yd',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $categoryId = DB::table('material_categories')->insertGetId([
            'category_code' => 'FABRIC-PHOTO',
            'category_name' => 'Fabric Photo Test',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $supplierUser = User::factory()->create();
        $supplierId = DB::table('supplier_profiles')->insertGetId([
            'user_id' => $supplierUser->getKey(),
            'supplier_name' => 'Fabric Supplier',
            'supplier_code' => 'SUP-PHOTO',
            'supplier_status_id' => $statusId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        for ($index = 1; $index <= 3; $index++) {
            $materialId = DB::table('material_catalog')->insertGetId([
                'material_category_id' => $categoryId,
                'measurement_unit_id' => $unitId,
                'material_name' => $index === 1 ? 'Cotton Fabric' : "Fabric {$index}",
                'material_code' => "FABRIC-PHOTO-{$index}",
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $listingId = DB::table('supplier_material_listings')->insertGetId([
                'supplier_profile_id' => $supplierId,
                'material_catalog_id' => $materialId,
                'availability_status_id' => $statusId,
                'listing_review_status_id' => $statusId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($index === 1) {
                DB::table('media')->insert([
                    'mediable_type' => SupplierMaterialListing::class,
                    'mediable_id' => $listingId,
                    'url' => 'materials/cotton-fabric.jpg',
                    'original_filename' => 'cotton-fabric.jpg',
                    'mime_type' => 'image/jpeg',
                    'size' => 100,
                    'uploaded_at' => now(),
                ]);
            }
        }

        $photoUrl = asset('storage/materials/cotton-fabric.jpg');
        $this->actingAs($admin)
            ->withSession(['active_role_id' => (int) $role->getKey()])
            ->get(route('role.module', [
                'roleSlug' => AdminDashboardAccess::slugFor($role),
                'module' => 'marketplace-monitoring',
            ]))
            ->assertOk()
            ->assertSee('Cotton Fabric')
            ->assertSee('data-photo-url="'.$photoUrl.'"', false)
            ->assertSee('src="'.$photoUrl.'"', false)
            ->assertViewHas('platformData', fn ($data) => $data['posted_listings_count'] === 3);
    }

    public function test_platform_admin_can_view_accounts_and_update_business_status(): void
    {
        [$admin, $role] = $this->createPlatformAdmin();
        [$activeStatusId, $suspendedStatusId] = $this->createBusinessStatuses();
        $owner = User::factory()->create([
            'first_name' => 'Morgan',
            'last_name' => 'Lee',
            'email' => 'morgan@example.test',
        ]);
        $businessId = DB::table('businesses')->insertGetId([
            'owner_user_id' => $owner->getKey(),
            'business_name' => 'Northstar Apparel',
            'business_code' => 'BUS-TEST-001',
            'business_email' => 'hello@northstar.example',
            'business_phone' => '+1 555 0100',
            'business_status_id' => $activeStatusId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $roleSlug = AdminDashboardAccess::slugFor($role);

        $this->actingAs($admin)
            ->withSession(['active_role_id' => (int) $role->getKey()])
            ->get(route('role.module', [
                'roleSlug' => $roleSlug,
                'module' => 'platform-business-management',
            ]))
            ->assertOk()
            ->assertSee('Northstar Apparel')
            ->assertSee('BUS-TEST-001')
            ->assertSee('Morgan Lee')
            ->assertDontSee('Royal Garment Factory Co.');

        $this->post(route('role.businesses.status.update', [
            'roleSlug' => $roleSlug,
            'business' => $businessId,
        ]), ['status' => 'suspended'])
            ->assertRedirect(route('role.module', [
                'roleSlug' => $roleSlug,
                'module' => 'platform-business-management',
            ]))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('businesses', [
            'id' => $businessId,
            'business_status_id' => $suspendedStatusId,
        ]);
    }

    public function test_platform_admin_cannot_set_an_unrecognized_business_status(): void
    {
        [$admin, $role] = $this->createPlatformAdmin();
        [$activeStatusId] = $this->createBusinessStatuses();
        $owner = User::factory()->create();
        $businessId = DB::table('businesses')->insertGetId([
            'owner_user_id' => $owner->getKey(),
            'business_name' => 'Northstar Apparel',
            'business_code' => 'BUS-TEST-002',
            'business_status_id' => $activeStatusId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->withSession(['active_role_id' => (int) $role->getKey()])
            ->post(route('role.businesses.status.update', [
                'roleSlug' => AdminDashboardAccess::slugFor($role),
                'business' => $businessId,
            ]), ['status' => 'deleted'])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('businesses', [
            'id' => $businessId,
            'business_status_id' => $activeStatusId,
        ]);
    }

    public function test_platform_admin_sees_owner_account_status_and_profile_photo_without_business_profile(): void
    {
        [$admin, $role] = $this->createPlatformAdmin();
        $owner = User::factory()->create([
            'account_type' => 'business_owner',
        ]);
        DB::table('media')->insert([
            'mediable_type' => User::class,
            'mediable_id' => $owner->getKey(),
            'url' => 'profile-images/business-owner.jpg',
            'original_filename' => 'business-owner.jpg',
            'mime_type' => 'image/jpeg',
            'size' => 100,
            'uploaded_at' => now(),
        ]);
        $profilePhotoUrl = route('business-owner.profile-image', ['user' => $owner->getKey()]);

        $response = $this->actingAs($admin)
            ->withSession(['active_role_id' => (int) $role->getKey()])
            ->get(route('role.module', [
                'roleSlug' => AdminDashboardAccess::slugFor($role),
                'module' => 'platform-business-management',
            ]));

        $response->assertOk()
            ->assertSee('Active')
            ->assertSee('data-photo-url="'.$profilePhotoUrl.'"', false)
            ->assertSee('src="'.$profilePhotoUrl.'"', false);
    }

    private function createPlatformAdmin(): array
    {
        $permission = Permission::create([
            'name' => 'manage system permissions',
            'guard_name' => 'web',
        ]);
        $role = Role::create([
            'name' => 'platform-admin',
            'guard_name' => 'web',
        ]);
        $role->givePermissionTo($permission);
        $admin = User::factory()->create();
        $admin->assignRole($role);

        return [$admin, $role];
    }

    private function createBusinessStatuses(): array
    {
        $categoryId = DB::table('master_data_categories')
            ->where('key', 'business-status')
            ->value('id');
        $activeId = DB::table('master_data_items')
            ->where('master_data_category_id', $categoryId)
            ->where('key', 'active')
            ->value('id');
        $suspendedId = DB::table('master_data_items')
            ->where('master_data_category_id', $categoryId)
            ->where('key', 'suspended')
            ->value('id');

        return [$activeId, $suspendedId];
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
