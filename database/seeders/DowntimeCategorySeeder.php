<?php

namespace Database\Seeders;

use App\Models\DowntimeCategory;
use App\Models\DowntimeCategoryVersion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DowntimeCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'WTP' => [
                ['E1', 'SPD'],
                ['E2', 'QCC'],
                ['E3', 'Training'],
                ['E4', 'STO'],
                ['E5', 'Project'],
                ['E6', 'No Kanban/ i no kanban'],
                ['E7', 'Brifing tambahan/ mendadak'],
                ['E8', 'Fire Drill'],
                ['E9', 'Improvement'],
                ['E10', 'Mati Listrik'],
                ['E11', 'PM/Repair terencana'],
                ['E12', 'Other (antistatic, 5S special, SP)'],
            ],

            'PLANNED' => [
                ['k1', '5S + 5 min talk'],
                ['k2', 'QC CHECK'],
                ['k3', 'Dandori (Change Over)'],
                ['k4', 'Set up'],
                ['k5', 'Machine Problem'],
                ['k6', 'Quality Problem'],
                ['k7', 'Material Problem'],
                ['k8', 'Others'],
            ],
        ];

        DB::transaction(function () use ($categories) {
            foreach ($categories as $type => $items) {
                foreach ($items as [$code, $name]) {

                    $category = DowntimeCategory::whereHas(
                        'versions',
                        function ($query) use ($code) {
                            $query->where('code', $code);
                        }
                    )->first();

                    if (!$category) {
                        $category = DowntimeCategory::create([
                            'category_type' => $type,
                            'is_active' => true,
                        ]);
                    }

                    DowntimeCategoryVersion::firstOrCreate(
                        [
                            'downtime_category_id' => $category->id,
                            'version_number' => 1,
                        ],
                        [
                            'code' => $code,
                            'name' => $name,
                            'unit' => 'min',
                            'effective_at' => now(),
                            'created_by' => null,
                        ]
                    );
                }
            }
        });
    }
}
