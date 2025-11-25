<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('gallery')->insert([
        ['name' => 'แกลลอรี่ภาพกิจกรรม'],
        ['name' => 'แกลลอรี่ชุมชน'],
        ]);//
    }
}
