<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Genre;
use App\Models\Platform;
use App\Models\Region;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RegionVideoFormatSeeder::class
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Company::factory()->create();

        Platform::factory()->createMany([
            [
                'name' => 'SG-1000',
                'slug' => 'sg-1000',
            ],
            [
                'name' => 'Master System',
                'slug' => 'master-system',
            ],
            [
                'name' => 'Mega Drive',
                'slug' => 'mega-drive',
            ],
            [
                'name' => 'Genesis',
                'slug' => 'genesis',
            ],
            [
                'name' => 'Game Gear',
                'slug' => 'game-gear',
            ],
            [
                'name' => 'Mega-CD',
                'slug' => 'mega-cd',
            ],
            [
                'name' => 'Sega-CD',
                'slug' => 'sega-cd',
            ],
            [
                'name' => 'Super 32X',
                'slug' => 'super-32-x',
            ],
            [
                'name' => 'Mega Drive 32X',
                'slug' => 'mega-drive-32-x',
            ],
            [
                'name' => 'Genesis 32X',
                'slug' => 'genesis-32-x',
            ],
            [
                'name' => 'Sega Pico',
                'slug' => 'pico',
            ],
            [
                'name' => 'Saturn',
                'slug' => 'saturn',
            ],
            [
                'name' => 'Dreamcast',
                'slug' => 'dreamcast',
            ],
        ]);
    }
}
