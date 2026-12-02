<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class GarmentHubRoleSeeder extends Seeder
{
    /**
     * Core roles used by GarmentHub.
     *
     * Business roles reuse the existing roles table and are distinguished
     * from platform roles through the role_scope column.
     */
    private const ROLES = [
        ['name' => 'Supplier', 'role_scope' => 'platform'],
        ['name' => 'business_owner', 'role_scope' => 'business'],
        ['name' => 'employer', 'role_scope' => 'business'],
    ];

    public function run(): void
    {
        foreach (self::ROLES as $definition) {
            Role::query()->firstOrCreate(
                [
                    'name' => $definition['name'],
                    'guard_name' => 'web',
                ],
                [
                    'role_scope' => $definition['role_scope'],
                ]
            );
        }
    }
}
