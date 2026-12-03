<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use Database\Seeders\GarmentHubPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GarmentHubPermissionSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_does_not_receive_supplier_workspace_access(): void
    {
        $superAdmin = Role::create([
            'name' => 'super-admin',
            'guard_name' => 'web',
        ]);

        $supplier = Role::create([
            'name' => 'Supplier',
            'guard_name' => 'web',
        ]);

        $this->seed(GarmentHubPermissionSeeder::class);

        $superAdmin->givePermissionTo(Permission::where('name', 'manage material listings')->firstOrFail());

        // Rerunning the seeder removes a grant left by an earlier version.
        $this->seed(GarmentHubPermissionSeeder::class);

        $this->assertFalse($superAdmin->fresh()->hasPermissionTo('manage material listings'));
        $this->assertTrue($supplier->fresh()->hasPermissionTo('manage material listings'));
    }
}
