<?php

namespace Database\Seeders;

use App\Models\ProductionGroup;
use Illuminate\Database\Seeder;

class ProductionGroupSeeder extends Seeder
{
    public function run(): void
    {
        ProductionGroup::updateOrCreate(
            ['code' => 'A'],
            [
                'name' => 'Group A',
                'is_active' => true,
            ]
        );

        ProductionGroup::updateOrCreate(
            ['code' => 'B'],
            [
                'name' => 'Group B',
                'is_active' => true,
            ]
        );
    }
}
