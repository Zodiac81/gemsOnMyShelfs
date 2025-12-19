<?php

namespace App\Filament\Resources\Genres\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GenreForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->unique(table: 'genres', column: 'name', ignoreRecord: true)
                    ->dehydrateStateUsing(fn ($state) => trim($state))
                    ->required(),
            ]);
    }
}
