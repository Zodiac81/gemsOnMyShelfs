<?php

namespace App\Filament\Resources\Games\Pages;

use App\Filament\Resources\Games\GameResource;
use App\Models\Game;
use App\Services\SegaRetro\SegaRetroService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGame extends EditRecord
{
    protected static string $resource = GameResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('syncSegaRetro')
                ->label('Sync with SegaRetro')
                ->icon('heroicon-s-arrow-path')
                ->button()
                ->color('info')
                ->action(function ($record, $livewire) {
                    $title = $record->title;
                    $service = app(SegaRetroService::class);
                    $data = $service->syncGame($title);

                    $livewire->form->fill(array_merge(
                        $livewire->form->getState(),
                        [
                            'publishers' => $data['publishers'] ?? [],
                            'developers' => $data['developers'] ?? [],
                            'genres' => $data['genres'] ?? [],
                            'description' => $data['description'] ?? null,
                        ]
                    ));
                }),
            Action::make('openSegaRetro')
                ->label('Open on SegaRetro')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('info')
                ->url(fn ($record) => 'https://segaretro.org/' . urlencode(str_replace(' ', '_', $record->title)))
                ->openUrlInNewTab(),
            DeleteAction::make()
                ->label('')
                ->icon('heroicon-s-trash'),
        ];
    }

    /**
     * @return void
     */
    protected function afterSave(): void
    {
        $game = $this->record;
        $data = $this->form->getState();

        if (isset($data['publishers'])) {
            $game->partners()
                ->wherePivot('role', 'publisher')
                ->detach();

            foreach ($data['publishers'] as $partnerId) {
                $game->partners()->attach($partnerId, [
                    'role' => 'publisher',
                ]);
            }
        }

        if (isset($data['developers'])) {
            $game->partners()
                ->wherePivot('role', 'developer')
                ->detach();

            foreach ($data['developers'] as $partnerId) {
                $game->partners()->attach($partnerId, [
                    'role' => 'developer',
                ]);
            }
        }
    }

    /**
     * @param array $data
     * @return array|mixed[]
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var Game $game */
        $game = $this->record;

        $data['publishers'] = $game->publishers()
            ->pluck('partners.id')
            ->toArray();

        $data['developers'] = $game->developers()
            ->pluck('partners.id')
            ->toArray();

        return $data;
    }
}
