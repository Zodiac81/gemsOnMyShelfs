<?php

namespace App\Services\SegaRetro;

use App\Models\Genre;
use App\Models\Partner;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class SegaRetroService
{
    /**
     * Sync with SegaRetro by title.
     *
     * @param string $title
     * @return array
     * @throws ConnectionException
     */
    public function syncGame(string $title): array
    {
        $apiUrl = 'https://segaretro.org/api.php';

        $response = Http::get($apiUrl, [
            'action' => 'query',
            'prop' => 'revisions',
            'rvprop' => 'content',
            'titles' => $title,
            'format' => 'json',
        ]);

        $pages = $response->json('query.pages', []);
        $page = reset($pages);
        $content = $page['revisions'][0]['*'] ?? '';


        $publishers = $this->parsePartners($content, 'publisher');
        $developers = $this->parsePartners($content, 'developer');
        $genres = $this->parseGenres($content, 'genre');
        $description = $this->parseDescription($content, $title);

        $developerIds = $this->getEntitiesIds(Partner::class, $developers);
        $publisherIds = $this->getEntitiesIds(Partner::class, $publishers);
        $genreIds = $this->getEntitiesIds(Genre::class, $genres);

        return [
            'developers' => $developerIds,
            'publishers' => $publisherIds,
            'genres' => $genreIds,
            'description' => $description,
        ];
    }

    /**
     * @param string $modelClass
     * @param array $names
     * @return array
     */
    protected function getEntitiesIds(string $modelClass, array $names): array
    {
        $ids = [];

        foreach ($names as $name) {
            $entity = $modelClass::firstOrCreate(
                ['name' => $name]
            );
            $ids[] = $entity->id;
        }

        return $ids;
    }

    /**
     * @param string $content
     * @param string $field
     * @return array
     */
    protected function parseGenres(string $content, string $field): array
    {
        if (preg_match('/\|\s*' . $field . '\s*=\s*(.+)/i', $content, $matches)) {
            $items = array_map('trim', explode(',', $matches[1]));

            $items = array_map(function($item) {
                $item = trim(preg_replace('/\{\{.*?\}\}/', '', $item));

                $item = preg_replace('/[^\p{Latin}0-9\s\-\_]/u', '', $item);

                return trim($item);
            }, $items);

            return array_filter($items);
        }

        return [];
    }

    /**
     * @param string $content
     * @param string $field
     * @return array
     */
    protected function parsePartners(string $content, string $field): array
    {
        $companies = [];

        if (preg_match('/\|\s*' . $field . '\s*=\s*(.+)/i', $content, $matches)) {
            $line = trim($matches[1]);

            // Looking for all templates {{company|…}}
            if (preg_match_all('/\{\{company\|(.*?)\}\}/', $line, $matches2)) {
                foreach ($matches2[1] as $part) {
                    $segments = explode('|', $part);
                    $name = trim($segments[0]);
                    $name = preg_replace('/\[\[(.*?)\]\]/', '$1', $name);
                    if ($name) $companies[] = $name;
                }
            } else {
                // No templates use only strings
                $parts = array_map('trim', explode(',', $line));
                foreach ($parts as $part) {
                    // Remove [[…]] и {{…}}
                    $part = preg_replace('/\[\[(.*?)\]\]/', '$1', $part);
                    $part = preg_replace('/\{\{.*?\}\}/', '', $part);
                    $part = trim($part);
                    if ($part) $companies[] = $part;
                }
            }
        }

        return array_unique($companies);
    }

    /**
     * @param string $content
     * @param string $pageName
     * @return string
     */
    protected function parseDescription(string $content, string $pageName): string
    {
        // 1.remove {{…}}
        $clean = preg_replace('/\{\{.*?\}\}/s', '', $content);

        // 2. remove [[…]]
        $clean = preg_replace_callback('/\[\[(.*?)\]\]/', function ($matches) {
            $parts = explode('|', $matches[1]);
            return trim(end($parts));
        }, $clean);

        // 3. remove |
        $clean = preg_replace('/^\|.*$/m', '', $clean);

        // 4.remove }} at start of a string
        $clean = preg_replace('/^\s*\}\}\s*\}\}?/m', '', $clean);

        // 5. remove /n and spaces
        $clean = preg_replace('/\n+/', "\n", $clean);

        // 6. get text to first ==
        if (preg_match('/^(.*?)==/s', $clean, $matches)) {
            $clean = trim($matches[1]);
        }

        // 7. replace header on game title
        $clean = preg_replace('/^\'{2,}/', $pageName . ' ', $clean);

        // 8. remove japanning title
        $clean = preg_replace('/[^\x00-\x7F]+/u', '', $clean);

        $clean = preg_replace('/\(\s*\)/', '', $clean);

        $clean = preg_replace('/\s+/', ' ', $clean);

        return mb_substr(trim($clean), 0, 300);
    }

}
