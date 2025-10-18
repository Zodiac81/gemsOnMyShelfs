<?php

namespace App\Console\Commands;

use DOMDocument;
use DOMXPath;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Console\Command\Command as CommandAlias;

class ScrapeSegaGamesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:scrape-sega-games';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scrape multiple Sega Retro pages and save as a merged JSON file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $urls = [
//            'https://segaretro.org/List_of_SG-1000_games_in_France',
//            'https://segaretro.org/List_of_SG-1000_games_in_Japan',
//            'https://segaretro.org/List_of_SG-1000_games_in_Australia',
//            'https://segaretro.org/List_of_SG-1000_games_in_New_Zealand',
//            'https://segaretro.org/List_of_SG-1000_games_in_Italy',
//            'https://segaretro.org/List_of_Master_System_games_in_the_United_States', // ms
//            'https://segaretro.org/List_of_Master_System_games_in_Brazil',
//            'https://segaretro.org/List_of_Master_System_games_in_France',
//            'https://segaretro.org/List_of_Master_System_games_in_Germany',
//            'https://segaretro.org/List_of_Master_System_games_in_Italy',
//            'https://segaretro.org/List_of_Master_System_games_in_Portugal',
//            'https://segaretro.org/List_of_Master_System_games_in_Spain',
//            'https://segaretro.org/List_of_Master_System_games_in_the_United_Kingdom',
//            'https://segaretro.org/List_of_Master_System_games_in_Japan',
//            'https://segaretro.org/List_of_Master_System_games_in_South_Korea',
//            'https://segaretro.org/List_of_Master_System_games_in_Australia',
//            'https://segaretro.org/List_of_Mega_Drive_games_in_the_United_States', // md
//            'https://segaretro.org/List_of_Mega_Drive_games_in_Canada',
//            'https://segaretro.org/List_of_Mega_Drive_games_in_Brazil',
//            'https://segaretro.org/List_of_Mega_Drive_games_in_France',
//            'https://segaretro.org/List_of_Mega_Drive_games_in_Germany',
//            'https://segaretro.org/List_of_Mega_Drive_games_in_Italy',
//            'https://segaretro.org/List_of_Mega_Drive_games_in_Portugal',
//            'https://segaretro.org/List_of_Mega_Drive_games_in_Spain',
//            'https://segaretro.org/List_of_Mega_Drive_games_in_the_United_Kingdom',
//            'https://segaretro.org/List_of_Mega_Drive_games_in_Asia',
//            'https://segaretro.org/List_of_Mega_Drive_games_in_Japan',
//            'https://segaretro.org/List_of_Mega_Drive_games_in_South_Korea',
//            'https://segaretro.org/List_of_Mega_Drive_games_in_Australia',
//            'https://segaretro.org/List_of_Mega-CD_games_in_the_United_States', // mega-cd
//            'https://segaretro.org/List_of_Mega-CD_games_in_Brazil',
//            'https://segaretro.org/List_of_Mega-CD_games_in_France',
//            'https://segaretro.org/List_of_Mega-CD_games_in_Germany',
//            'https://segaretro.org/List_of_Mega-CD_games_in_Portugal',
//            'https://segaretro.org/List_of_Mega-CD_games_in_Spain',
//            'https://segaretro.org/List_of_Mega-CD_games_in_the_United_Kingdom',
//            'https://segaretro.org/List_of_Mega-CD_games_in_Asia',
//            'https://segaretro.org/List_of_Mega-CD_games_in_Japan',
//            'https://segaretro.org/List_of_Mega-CD_games_in_South_Korea',
//            'https://segaretro.org/List_of_Mega-CD_games_in_Australia',
//            'https://segaretro.org/List_of_32X_games_in_the_United_States', //32X
//            'https://segaretro.org/List_of_32X_games_in_Brazil',
//            'https://segaretro.org/List_of_32X_games_in_Germany',
//            'https://segaretro.org/List_of_32X_games_in_the_United_Kingdom',
//            'https://segaretro.org/List_of_32X_games_in_Japan',
//            'https://segaretro.org/List_of_32X_games_in_Australia',
//            'https://segaretro.org/List_of_Pico_games_in_the_United_States', //Pico
//            'https://segaretro.org/List_of_Pico_games_in_Brazil',
//            'https://segaretro.org/List_of_Pico_games_in_France',
//            'https://segaretro.org/List_of_Pico_games_in_Italy',
//            'https://segaretro.org/List_of_Pico_games_in_the_United_Kingdom',
//            'https://segaretro.org/List_of_Pico_games_in_Japan',
//            'https://segaretro.org/List_of_Saturn_games_in_the_United_States', // Saturn
//            'https://segaretro.org/List_of_Saturn_games_in_Brazil',
//            'https://segaretro.org/List_of_Saturn_games_in_France',
//            'https://segaretro.org/List_of_Saturn_games_in_Germany',
//            'https://segaretro.org/List_of_Saturn_games_in_Italy',
//            'https://segaretro.org/List_of_Saturn_games_in_Portugal',
//            'https://segaretro.org/List_of_Saturn_games_in_Spain',
//            'https://segaretro.org/List_of_Saturn_games_in_the_United_Kingdom',
//            'https://segaretro.org/List_of_Saturn_games_in_Japan',
//            'https://segaretro.org/List_of_Saturn_games_in_South_Korea',
//            'https://segaretro.org/List_of_Saturn_games_in_Australia',
//            'https://segaretro.org/List_of_Dreamcast_games_in_the_United_States', // Dreamcast
//            'https://segaretro.org/List_of_Dreamcast_games_in_Brazil',
//            'https://segaretro.org/List_of_Dreamcast_games_in_France',
//            'https://segaretro.org/List_of_Dreamcast_games_in_Germany',
//            'https://segaretro.org/List_of_Dreamcast_games_in_Portugal',
//            'https://segaretro.org/List_of_Dreamcast_games_in_Spain',
//            'https://segaretro.org/List_of_Dreamcast_games_in_the_United_Kingdom',
//            'https://segaretro.org/List_of_Dreamcast_games_in_Australia',
//            'https://segaretro.org/List_of_Dreamcast_games_in_Japan'
            'https://segaretro.org/List_of_Game_Gear_games_in_Japan', //GG
            'https://segaretro.org/List_of_Game_Gear_games_in_the_United_States',
            'https://segaretro.org/List_of_Game_Gear_games_in_South_Korea',
            'https://segaretro.org/List_of_Game_Gear_games_in_Brazil',
            'https://segaretro.org/List_of_Game_Gear_games_in_Portugal',
            'https://segaretro.org/List_of_Game_Gear_games_in_the_United_Kingdom'

        ];

        $allGames = [];

        foreach ($urls as $url) {
            $this->info("Fetching: {$url}");

            $games = $this->scrapeGamesFromUrl($url);

            if (!empty($games)) {
                foreach ($games as $game) {
                    $title = $game['title'] ?? null;

                    // Avoid duplicates by title
                    if ($title && !isset($allGames[$title])) {
                        $allGames[$title] = $game;
                    }
                }
            }
        }

        if (empty($allGames)) {
            $this->error('No games found. Check URLs or HTML structure.');
            return CommandAlias::FAILURE;
        }


        // Save to JSON (values only, not associative keys)
        $jsonData = array_values($allGames);
        usort($jsonData, fn($a, $b) => strcasecmp($a['title'], $b['title']));

        $filePath = 'scraped/sega_game_gear.json';
        Storage::disk('local')->put($filePath, json_encode($jsonData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $this->info('✅ Scraping completed.');
        $this->info('Saved to: ' . storage_path("app/{$filePath}"));
        $this->info('Total unique games: ' . count($jsonData));

        return CommandAlias::SUCCESS;
    }

    /**
     * Scrape one URL and return parsed games.
     */
    private function scrapeGamesFromUrl(string $url): array
    {
        $html = @file_get_contents($url);
        if (!$html) {
            $this->warn("⚠️ Failed to fetch {$url}");
            return [];
        }

        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML($html);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);
        $rows = $xpath->query('//table[contains(@class,"prettytable")]//tbody/tr');

        $games = [];

        foreach ($rows as $row) {
            $cols = $row->getElementsByTagName('td');

            if ($cols->length >= 3) {
                $games[] = [
                    'title' => trim($cols->item(0)->textContent),
                    'released_at' => trim($cols->item(1)->textContent)
                ];
            }
        }

        $this->info('Parsed ' . count($games) . ' games from this page.');
        return $games;
    }
}
