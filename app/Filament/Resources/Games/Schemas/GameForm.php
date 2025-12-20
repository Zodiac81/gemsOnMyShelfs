<?php

namespace App\Filament\Resources\Games\Schemas;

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
                Select::make('publishers')
                    ->options(Partner::query()->pluck('name', 'id'))
                    ->multiple()
                    ->preload()
                    ->searchable(),
                Select::make('developers')
                    ->options(Partner::query()->pluck('name', 'id'))
                    ->multiple()
                    ->preload()
                    ->searchable(),
                Select::make('genres')
                    ->relationship('genres', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable(),
                Textarea::make('description')
            ]);
    }
}
