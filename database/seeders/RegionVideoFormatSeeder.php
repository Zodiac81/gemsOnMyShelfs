<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionVideoFormatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('regions')->insert([
            [
                'name' => 'Europe/Australia/South America',
                'code' => 'PAL'
            ],
            [
                'name' => 'North America/Canada',
                'code' => 'NTSC-U/C'
            ],
            [
                'name' => 'Japan/Asia',
                'code' => 'NTSC-J'
            ]
        ]);
    }
}
