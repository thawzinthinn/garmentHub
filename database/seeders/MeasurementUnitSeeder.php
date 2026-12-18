<?php

namespace Database\Seeders;

use App\Models\MeasurementUnit;
use Illuminate\Database\Seeder;

class MeasurementUnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['unit_code' => 'PCS', 'unit_name' => 'Piece', 'unit_symbol' => 'pcs'],
            ['unit_code' => 'SET', 'unit_name' => 'Set', 'unit_symbol' => 'set'],
            ['unit_code' => 'PAIR', 'unit_name' => 'Pair', 'unit_symbol' => 'pr'],
            ['unit_code' => 'DOZ', 'unit_name' => 'Dozen', 'unit_symbol' => 'doz'],
            ['unit_code' => 'M', 'unit_name' => 'Meter', 'unit_symbol' => 'm'],
            ['unit_code' => 'YD', 'unit_name' => 'Yard', 'unit_symbol' => 'yd'],
            ['unit_code' => 'CM', 'unit_name' => 'Centimeter', 'unit_symbol' => 'cm'],
            ['unit_code' => 'KG', 'unit_name' => 'Kilogram', 'unit_symbol' => 'kg'],
            ['unit_code' => 'G', 'unit_name' => 'Gram', 'unit_symbol' => 'g'],
            ['unit_code' => 'L', 'unit_name' => 'Liter', 'unit_symbol' => 'L'],
            ['unit_code' => 'ROLL', 'unit_name' => 'Roll', 'unit_symbol' => 'roll'],
            ['unit_code' => 'CONE', 'unit_name' => 'Cone', 'unit_symbol' => 'cone'],
            ['unit_code' => 'BOX', 'unit_name' => 'Box', 'unit_symbol' => 'box'],
        ];

        foreach ($units as $unit) {
            MeasurementUnit::firstOrCreate(
                ['unit_code' => $unit['unit_code']],
                [
                    'unit_name' => $unit['unit_name'],
                    'unit_symbol' => $unit['unit_symbol'],
                    'is_active' => true,
                ]
            );
        }
    }
}
