<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FptkTableSeeder extends Seeder
{
    public function run()
    {
        foreach (range(1, 10) as $i) {
            DB::table('fptk')->insert([
                'name' => 'FPTK ' . $i,
                'status' => collect(['open', 'closed', 'hold'])->random(),
                'created_at' => now()->subDays(rand(1, 60)),
                'updated_at' => now(),
            ]);
        }
    }
}
