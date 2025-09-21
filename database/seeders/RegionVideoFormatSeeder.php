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
                'name' => 'Europe',
                'code' => 'PAL'
            ],
            [
                'name' => 'North America',
                'code' => 'NTSC-U/C'
            ],
            [
                'name' => 'Japan',
                'code' => 'NTSC-U/C'
            ],
            [
                'name' => 'South Korea',
                'code' => 'NTSC-J (KR)'
            ],
            [
                'name' => 'South America',
                'code' => 'PAL-N'
            ],
            [
                'name' => 'China',
                'code' => 'NTSC-C'
            ],
            [
                'name' => 'Brazil',
                'code' => 'PAL-M'
            ],
            [
                'name' => 'Taiwan',
                'code' => 'NTSC-J (TW)'
            ]
        ]);
    }
}
