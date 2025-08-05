<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ApplicantsTableSeeder extends Seeder
{
    public function run()
    {
        $divisions = ['Sewing', 'Ironing', 'TC', 'Folding', 'QC'];
        foreach (range(1, 30) as $i) {
            DB::table('applicants')->insert([
                'name' => 'Pelamar ' . $i,
                'position' => $i % 2 == 0 ? 'operator' : 'staff',
                'division' => $divisions[array_rand($divisions)],
                'created_at' => now()->subDays(rand(0, 180)),
                'updated_at' => now(),
            ]);
        }
    }
}
