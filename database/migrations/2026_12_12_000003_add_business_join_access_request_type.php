<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        DB::table('master_data_categories')->updateOrInsert(
            ['key' => 'business-access-request-type'],
            [
                'name' => 'Business Access Request Type',
                'description' => 'Types of requests to join or access a business.',
                'sort_order' => 9,
                'is_active' => true,
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );

        $categoryId = DB::table('master_data_categories')
            ->where('key', 'business-access-request-type')
            ->value('id');

        DB::table('master_data_items')->updateOrInsert(
            [
                'master_data_category_id' => $categoryId,
                'key' => 'join-business',
            ],
            [
                'value' => 'Join Business',
                'label' => 'Join Business',
                'description' => 'An employee requests to join a business.',
                'sort_order' => 1,
                'is_active' => true,
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );
    }

    public function down(): void
    {
        $categoryId = DB::table('master_data_categories')
            ->where('key', 'business-access-request-type')
            ->value('id');

        if (!$categoryId) {
            return;
        }

        $itemId = DB::table('master_data_items')
            ->where('master_data_category_id', $categoryId)
            ->where('key', 'join-business')
            ->value('id');

        if ($itemId && !DB::table('business_access_requests')->where('request_type_id', $itemId)->exists()) {
            DB::table('master_data_items')->where('id', $itemId)->delete();
        }

        if (!DB::table('master_data_items')->where('master_data_category_id', $categoryId)->exists()) {
            DB::table('master_data_categories')->where('id', $categoryId)->delete();
        }
    }
};
