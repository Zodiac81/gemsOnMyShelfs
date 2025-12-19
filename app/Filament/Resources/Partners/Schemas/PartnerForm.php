<?php

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->unique(table: 'partners', column: 'name', ignoreRecord: true)
                    ->dehydrateStateUsing(fn ($state) => trim($state)),
                TextInput::make('website')
                    ->url(),
            ]);
    }
}
