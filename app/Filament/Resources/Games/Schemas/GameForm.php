<?php

namespace App\Filament\Resources\Games\Schemas;

use App\Enum\PlayerNumberEnum;
use App\Enum\RatingSystemEnum;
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
                TextInput::make('release_year'),
                Select::make('age_rating')
                    ->label('Age rating')
                    ->options(RatingSystemEnum::options())
                    ->searchable(),
                Select::make('number_of_players')
                    ->label('Number Of Players')
                    ->options(collect(PlayerNumberEnum::cases())
                        ->mapWithKeys(fn($case) => [$case->value => $case->label()])
                        ->toArray()
                    ),
                Textarea::make('description'),
                Select::make('genres')
                    ->label('Genres')
                    ->multiple()
                    ->relationship('genres', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('developers')
                    ->label('Developers')
                    ->multiple()
                    ->relationship('developers', 'name')
                    ->searchable()
                    ->preload(),
            ]);
    }
}
