<?php

namespace App\Filament\Resources\Games\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReleasesRelationManager extends RelationManager
{
    protected static string $relationship = 'releases';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('alt_title')
                    ->required()
                    ->afterStateHydrated(function ($set, $state) {
                        if (blank($state)) {
                            $set('alt_title', $this->getOwnerRecord()?->title);
                        }
                    }),
                Select::make('platform_id')
                    ->relationship('platform', 'name')
                    ->required(),
                Select::make('region_id')
                    ->relationship('region', 'code')
                    ->required(),
                DatePicker::make('released_at')
                    ->label('Release')
                    ->closeOnDateSelection()
                    ->minDate('1983-01-01')
                    ->maxDate('2007-12-31')
                    ->format('Y-m-d'),
                TextInput::make('catalog_number')
                    ->dehydrateStateUsing(fn ($state) => trim($state)),
                Checkbox::make('is_exclusive')
                    ->label('Exclusive')
                    ->inline(false),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('release')
            ->columns([
                TextColumn::make('alt_title')
                    ->label('Region Title')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('platform.name')
                    ->label('Platform')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('platform.company.name')
                    ->label('Company')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('region.code')
                    ->label('Region')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('released_at')
                    ->label('Release')
                    ->searchable(),
                TextColumn::make('catalog_number')
                    ->label('Catalog Number')
                    ->searchable(),
                 IconColumn::make('is_exclusive')
                     ->label('Exclusive')
                     ->boolean()
                     ->trueIcon('heroicon-o-check-circle')
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
