<?php

namespace App\Filament\Resources\Games\Schemas;

use App\Enum\PlayerNumberEnum;
use App\Enum\RatingSystemEnum;
use App\Filament\CustomComponents\PartnerSelect;
use App\Models\Partner;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GameForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title'),
                TextInput::make('slug'),
                Select::make('number_of_players')
                    ->label('Number Of Players')
                    ->options(collect(PlayerNumberEnum::cases())
                        ->mapWithKeys(fn($case) => [$case->value => $case->label()])
                        ->toArray()
                    ),
                Select::make('genres')
                    ->label('Genres')
                    ->relationship('genres', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable(),
                PartnerSelect::make('developers')
                    ->label('Developers')
                    ->relationship('developers', 'name')
                    ->options(Partner::query()->pluck('name', 'id'))
                    ->role('developer'),
                PartnerSelect::make('publishers')
                    ->label('Publishers')
                    ->relationship('publishers', 'name')
                    ->options(Partner::query()->pluck('name', 'id'))
                    ->role('publisher'),
                Textarea::make('description')
            ]);
    }
}
