<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommunitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('communities')->insert([
        [
                'name' => 'ชุมชนบ้านดอน',
                'lat' => 14.123456,
                'long' => 100.123456,
                'district' => 'เมือง',
                'province' => 'นครราชสีมา',
            ],
            [
                'name' => 'ชุมชนบ้านหนองแตงโม',
                'lat' => 14.654321,
                'long' => 100.654321,
                'district' => 'ปากช่อง',
                'province' => 'นครราชสีมา',
            ],
    ]);
    }
}

