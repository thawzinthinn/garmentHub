<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(GarmentHubRoleSeeder::class);

        if (app()->environment(['local', 'testing'])) {
            $this->call(LocalRbacSeeder::class);
            $this->call(GarmentHubPermissionSeeder::class);
            $this->call(MessageSeeder::class);
            $this->call(MasterDataCategorySeeder::class);
            $this->call(MasterDataItemSeeder::class);
            $this->call(MaterialCategorySeeder::class);
            $this->call(MeasurementUnitSeeder::class);
            $this->call(GarmentHubUserSeeder::class);
            $this->call(MyanmarAdministrativeDivisionSeeder::class);
        }
    }
}
