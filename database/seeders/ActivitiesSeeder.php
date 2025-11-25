<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ActivitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('activities')->insert([
        ['name' => 'งานบุญประจำปี', 'date' => '2025-02-10'],
        ['name' => 'ประเพณีเกี่ยวข้าว', 'date' => '2025-03-15'],
    ]);
    }
}
