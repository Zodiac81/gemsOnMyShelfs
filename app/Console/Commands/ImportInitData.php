<?php

namespace App\Console\Commands;

use App\Models\Developer;
use App\Models\Game;
use App\Models\Genre;
use App\Models\Manufacturer;
use App\Models\Platform;
use App\Models\Publisher;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Console\Command\Command as CommandAlias;

class ImportInitData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-data {path} {entity}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Load a JSON file and seed the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $path = storage_path('app/public/games_data/' . $this->argument('path'));
        $entity = $this->argument('entity');

        if (!File::exists($path)) {
            $this->error("File not found at: $path");
            return CommandAlias::FAILURE;
        }

        $json = File::get($path);
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->error("JSON parse error: " . json_last_error_msg());
            return CommandAlias::FAILURE;
        }

        foreach ($data as $item) {
            switch ($entity) {
                case('game'): $this->seedGames($item);
                    break;
                case('developer'): $this->seedDevs($item);
                    break;
                case('publisher'): $this->seedPublishers($item);
                    break;
                case('genre'): $this->seedGenres($item);
                    break;
            }
        }

        $this->info("Seeded " . count($data) . " records successfully.");

        return CommandAlias::SUCCESS;
    }

    protected function seedGames($item): void
    {
        Game::updateOrCreate(
            ['title' => $item['title']],
            [
                'title' => $item['title'],
                'slug' => Str::slug($item['title']),
                'release_year' => $item['release_year'],
            ]
        );
    }

    protected function seedDevs($item): void
    {
        Developer::updateOrCreate(
            ['name' => $item['name']],
            [
                'name' => $item['name']
            ]
        );
    }

    protected function seedPublishers($item): void
    {
        Publisher::updateOrCreate(
            ['name' => $item['name']],
            [
                'name' => $item['name']
            ]
        );
    }

    protected function seedGenres($item): void
    {
        Genre::updateOrCreate(
            ['name' => $item['name']],
            [
                'name' => $item['name']
            ]
        );
    }
}
