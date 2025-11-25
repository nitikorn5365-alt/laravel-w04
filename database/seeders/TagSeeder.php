<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tag')->insert([
            ['tag_name' => 'ชุมชนท่องเที่ยว'],
            ['tag_name' => 'เกษตรอินทรีย์'],
            ['tag_name' => 'งานคราฟต์'],
        ]);
    }
}
