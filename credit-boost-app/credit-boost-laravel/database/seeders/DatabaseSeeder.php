<?php

namespace Database\Seeders;

use App\Models\LimitOption;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $limits = [
            ['limit_amount' => 5000, 'fee_amount' => 99, 'popular' => false, 'sort_order' => 1],
            ['limit_amount' => 7500, 'fee_amount' => 150, 'popular' => false, 'sort_order' => 2],
            ['limit_amount' => 10000, 'fee_amount' => 240, 'popular' => false, 'sort_order' => 3],
            ['limit_amount' => 12500, 'fee_amount' => 360, 'popular' => false, 'sort_order' => 4],
            ['limit_amount' => 16000, 'fee_amount' => 450, 'popular' => false, 'sort_order' => 5],
            ['limit_amount' => 21000, 'fee_amount' => 570, 'popular' => false, 'sort_order' => 6],
            ['limit_amount' => 25500, 'fee_amount' => 670, 'popular' => true, 'sort_order' => 7],
            ['limit_amount' => 30000, 'fee_amount' => 780, 'popular' => true, 'sort_order' => 8],
            ['limit_amount' => 35000, 'fee_amount' => 910, 'popular' => false, 'sort_order' => 9],
            ['limit_amount' => 40000, 'fee_amount' => 1050, 'popular' => false, 'sort_order' => 10],
            ['limit_amount' => 45000, 'fee_amount' => 1200, 'popular' => false, 'sort_order' => 11],
            ['limit_amount' => 50000, 'fee_amount' => 1400, 'popular' => false, 'sort_order' => 12],
            ['limit_amount' => 60000, 'fee_amount' => 1600, 'popular' => false, 'sort_order' => 13],
            ['limit_amount' => 70000, 'fee_amount' => 2000, 'popular' => false, 'sort_order' => 14],
        ];

        foreach ($limits as $limit) {
            LimitOption::create([
                'id' => Str::uuid(),
                'limit_amount' => $limit['limit_amount'],
                'fee_amount' => $limit['fee_amount'],
                'popular' => $limit['popular'],
                'available' => true,
                'sort_order' => $limit['sort_order'],
            ]);
        }
    }
}
