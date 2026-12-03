<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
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
}
