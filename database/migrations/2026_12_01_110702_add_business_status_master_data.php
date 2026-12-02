<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $now = now();

        // Create Business Status category.
        $categoryId = DB::table('master_data_categories')
            ->where('key', 'business-status')
            ->value('id');

        if (!$categoryId) {
            $categoryId = DB::table('master_data_categories')
                ->insertGetId([
                    'key' => 'business-status',
                    'name' => 'Business Status',
                    'description' => 'Status of a registered business',
                    'sort_order' => 10,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
        }

        // Insert business status values.
        $statuses = [
            ['key' => 'active', 'value' => 'Active'],
            ['key' => 'inactive', 'value' => 'Inactive'],
            ['key' => 'suspended', 'value' => 'Suspended'],
        ];

        foreach ($statuses as $index => $status) {
            DB::table('master_data_items')->insertOrIgnore([
                'master_data_category_id' => $categoryId,
                'key' => $status['key'],
                'value' => $status['value'],
                'label' => $status['value'],
                'description' => null,
                'sort_order' => $index + 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        // Preserve master data during rollback.
    }
};
