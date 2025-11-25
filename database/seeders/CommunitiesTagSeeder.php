<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommunitiesTagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('communities_tag')->insert([
        ['communities_id' => 1, 'tag_id' => 1],
        ['communities_id' => 1, 'tag_id' => 3],
        ['communities_id' => 2, 'tag_id' => 2],
    ]);
    }
}
