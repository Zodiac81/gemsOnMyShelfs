<?php

namespace App\Filament\Resources\Platforms\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PlatformForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                Select::make('company_id')
                    ->relationship('company', 'name')
                    ->required(),
                DatePicker::make('release_year')
                    ->label('Release')
                    ->closeOnDateSelection()
                    ->minDate('1983-01-01')
                    ->maxDate('1999-01-01')
                    ->format('Y-m-d'),
            ]);
    }
}
