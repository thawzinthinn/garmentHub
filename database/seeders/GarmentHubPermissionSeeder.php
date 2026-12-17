<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class GarmentHubPermissionSeeder extends Seeder
{
    private const PERMISSIONS = [
        'view supplier marketplace',
        'manage material listings',
        'view material requests',
        'view shipments and delivery',
        'view rfqs',
        'view quotations',
        'view purchase orders',
        'view purchase history',
        'view goods receiving',
        'view inventory',
        'view raw materials',
        'view finished goods',
        'view products',
        'view manufacturing',
        'view customers',
        'view sales',
        'view sales history',
        'view payments',
        'view payment history',
        'view expenses',
        'view employee wages',
        'view employees',
        'view reports',
        'view business profile',
        'view production tasks',
        'view production progress',
        'record material usage',
        'view quality control',
        'submit daily reports',
    ];

    private const BUSINESS_OWNER_PERMISSIONS = [
        'view supplier marketplace',
        'view rfqs',
        'view purchase orders',
        'view purchase history',
        'view goods receiving',
        'view inventory',
        'view raw materials',
        'view finished goods',
        'view products',
        'view manufacturing',
        'view customers',
        'view sales',
        'view sales history',
        'view payments',
        'view payment history',
        'view expenses',
        'view employee wages',
        'view employees',
        'view reports',
        'view business profile',
    ];

    private const EMPLOYER_PERMISSIONS = [
        'view employee wages',
        'view goods receiving',
        'view raw materials',
        'view finished goods',
        'view production tasks',
        'view production progress',
        'record material usage',
        'view quality control',
        'submit daily reports',
    ];

    private const SUPPLIER_PERMISSIONS = [
        'manage material listings',
        'view material requests',
        'view shipments and delivery',
        'view quotations',
        'view purchase orders',
    ];

    private const ROLE_PERMISSIONS = [
        'business_owner' => self::BUSINESS_OWNER_PERMISSIONS,
        'employer' => self::EMPLOYER_PERMISSIONS,
        'Supplier' => self::SUPPLIER_PERMISSIONS,
        'super-admin' => [
            'view supplier marketplace',
            'view material requests',
            'view shipments and delivery',
            'view rfqs',
            'view quotations',
            'view purchase orders',
            'view purchase history',
            'view goods receiving',
            'view inventory',
            'view raw materials',
            'view products',
            'view manufacturing',
            'view customers',
            'view sales',
            'view sales history',
            'view payments',
            'view payment history',
            'view expenses',
            'view employee wages',
            'view employees',
            'view reports',
            'view business profile',
            'view production tasks',
            'view production progress',
            'record material usage',
            'view quality control',
            'submit daily reports',
        ],
    ];

    public function run(): void
    {
        $permissions = collect(self::PERMISSIONS)->mapWithKeys(
            fn (string $name): array => [
                $name => Permission::query()->firstOrCreate([
                    'name' => $name,
                    'guard_name' => 'web',
                ]),
            ]
        );

        foreach (self::ROLE_PERMISSIONS as $roleName => $permissionNames) {
            $role = Role::query()
                ->where('name', $roleName)
                ->where('guard_name', 'web')
                ->first();

            if (! $role) {
                continue;
            }

            if ($roleName === 'super-admin') {
                $role->revokePermissionTo('manage material listings');
            }

            foreach ($permissionNames as $permissionName) {
                if ($permissions->has($permissionName)) {
                    $role->givePermissionTo($permissions->get($permissionName));
                }
            }
        }
    }
}
