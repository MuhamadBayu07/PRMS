<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProductionGroupSeeder::class,
            DowntimeCategorySeeder::class,
            UserSeeder::class,
        ]);
    }
}
