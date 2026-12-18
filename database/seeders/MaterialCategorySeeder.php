<?php

namespace Database\Seeders;

use App\Models\MaterialCategory;
use Illuminate\Database\Seeder;

class MaterialCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['category_code' => 'FABRIC', 'category_name' => 'Fabric', 'description' => 'Main and lining fabrics.'],
            ['category_code' => 'THREAD', 'category_name' => 'Thread', 'description' => 'Sewing and embroidery threads.'],
            ['category_code' => 'TRIM', 'category_name' => 'Trims', 'description' => 'Garment trims and finishing materials.'],
            ['category_code' => 'BUTTON', 'category_name' => 'Buttons', 'description' => 'Buttons and button fasteners.'],
            ['category_code' => 'ZIPPER', 'category_name' => 'Zippers', 'description' => 'Zippers and related closures.'],
            ['category_code' => 'LABEL', 'category_name' => 'Labels', 'description' => 'Brand, size, and care labels.'],
            ['category_code' => 'INTERLINING', 'category_name' => 'Interlining', 'description' => 'Interlining and reinforcement materials.'],
            ['category_code' => 'PACKAGING', 'category_name' => 'Packaging', 'description' => 'Bags, cartons, and packaging supplies.'],
        ];

        foreach ($categories as $category) {
            MaterialCategory::firstOrCreate(
                ['category_code' => $category['category_code']],
                [
                    'category_name' => $category['category_name'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
