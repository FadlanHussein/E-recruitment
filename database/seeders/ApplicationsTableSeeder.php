<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApplicationsTableSeeder extends Seeder
{
    public function run()
    {
        foreach (range(1, 60) as $i) {
            DB::table('applications')->insert([
                'applicant_id' => rand(1, 30), // asumsi ada 30 pelamar
                'type' => $i % 2 == 0 ? 'A' : 'B',
                'created_at' => now()->subMonths(rand(0, 5)),
                'updated_at' => now(),
            ]);
        }
    }
}
