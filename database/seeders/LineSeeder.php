<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LineSeeder extends Seeder
{
    public function run(): void
    {
        $lines = [
            [
                'code' => 'AS-100',
                'name' => 'Assembly Line 100',
            ],
            [
                'code' => 'AS-101',
                'name' => 'Assembly Line 101',
            ],
            [
                'code' => 'AS-102',
                'name' => 'Assembly Line 102',
            ],
            [
                'code' => 'AS-103',
                'name' => 'Assembly Line 103',
            ],
            [
                'code' => 'AS-200',
                'name' => 'Assembly Line 200',
            ],
            [
                'code' => 'AS-201',
                'name' => 'Assembly Line 201',
            ],
            [
                'code' => 'AS-020',
                'name' => 'Assembly Line 020',
            ],
            [
                'code' => 'AS-021',
                'name' => 'Assembly Line 021',
            ],
            [
                'code' => 'AS-030',
                'name' => 'Assembly Line 030',
            ],
            [
                'code' => 'CL-11',
                'name' => 'CL 11',
            ],
        ];

        foreach ($lines as $line) {
            $existingLine = DB::table('lines')
                ->where('code', $line['code'])
                ->first();

            if ($existingLine) {
                DB::table('lines')
                    ->where('id', $existingLine->id)
                    ->update([
                        'is_active' => true,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('lines')->insert([
                    'code' => $line['code'],
                    'name' => $line['name'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
