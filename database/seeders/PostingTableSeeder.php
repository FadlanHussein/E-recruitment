<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostingTableSeeder extends Seeder
{
    public function run()
    {
        foreach (range(1, 10) as $i) {
            DB::table('posting')->insert([
                'title' => 'Postingan ' . $i,
                'status' => rand(0, 1) ? 'open' : 'closed',
                'created_at' => now()->subDays(rand(1, 60)),
                'updated_at' => now(),
            ]);
        }
    }
}
