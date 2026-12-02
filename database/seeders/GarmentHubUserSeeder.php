<?php

namespace Database\Seeders;

use App\Models\MasterDataItem;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GarmentHubUserSeeder extends Seeder
{
    public const PASSWORD = 'LocalOnly!2026';

    /**
     * Sample accounts for each GarmentHub role.
     *
     * These accounts are local-only, matching LocalRbacSeeder.
     */
    private const USERS = [
        [
            'first_name' => 'Super',
            'last_name' => 'Admin',
            'email' => 'superadmin@garmenthub.test',
            'account_type' => null,
            'role' => 'super-admin',
        ],
        [
            'first_name' => 'Business',
            'last_name' => 'Owner',
            'email' => 'business.owner@garmenthub.test',
            'account_type' => 'business_owner',
            'role' => 'business_owner',
        ],
        [
            'first_name' => 'Employer',
            'last_name' => 'User',
            'email' => 'employer@garmenthub.test',
            'account_type' => 'employee',
            'role' => 'employer',
        ],
        [
            'first_name' => 'Supplier',
            'last_name' => 'User',
            'email' => 'supplier@garmenthub.test',
            'account_type' => 'supplier',
            'role' => 'Supplier',
        ],
    ];

    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $activeStatusId = MasterDataItem::query()
            ->where('key', 'active')
            ->whereHas('category', fn ($query) => $query->where('key', 'status'))
            ->value('id');

        foreach (self::USERS as $definition) {
            $user = User::query()->firstOrCreate(
                ['email' => $definition['email']],
                [
                    'first_name' => $definition['first_name'],
                    'last_name' => $definition['last_name'],
                    'password' => Hash::make(self::PASSWORD),
                ]
            );

            $attributes = [];

            if (! $user->email_verified_at) {
                $attributes['email_verified_at'] = now();
            }

            if (! $user->account_type) {
                $attributes['account_type'] = $definition['account_type'];
            }

            if ($activeStatusId && ! $user->account_status_id) {
                $attributes['account_status_id'] = $activeStatusId;
            }

            if ($attributes) {
                $user->forceFill($attributes)->save();
            }

            $role = Role::query()
                ->where('name', $definition['role'])
                ->where('guard_name', 'web')
                ->first();

            if ($role && ! $user->hasRole($role)) {
                $user->assignRole($role);
            }
        }
    }
}
// password - LocalOnly!2026