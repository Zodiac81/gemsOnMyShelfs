<?php

namespace App\Filament\Resources\Games\Schemas;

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
//                Select::make('number_of_players')
//                    ->label('Number Of Players')
//                    ->options(collect(PlayerNumberEnum::cases())
//                        ->mapWithKeys(fn($case) => [$case->value => $case->label()])
//                        ->toArray()
//                    ),
                PartnerSelect::make('publishers')
                    ->label('Publishers')
                    ->relationship('publishers', 'name')
                    ->options(Partner::query()->pluck('name', 'id'))
                    ->role('publisher'),
                PartnerSelect::make('developers')
                    ->label('Developers')
                    ->relationship('developers', 'name')
                    ->options(Partner::query()->pluck('name', 'id'))
                    ->role('developer'),
                Select::make('genres')
                    ->label('Genres')
                    ->relationship('genres', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable(),
                Textarea::make('description')
            ]);
    }
}
