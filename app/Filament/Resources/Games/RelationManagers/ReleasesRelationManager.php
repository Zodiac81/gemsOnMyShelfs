<?php

namespace App\Filament\Resources\Games\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\CheckboxColumn;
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
                    ->afterStateHydrated(function ($set, $state, $record) {
                        if (blank($state)) {
                            $set('alt_title', $this->getOwnerRecord()?->title);
                        }
                    }),
                Select::make('platform_id')
                    ->relationship('platform', 'name')
                    ->required(),
                Select::make('region_id')
                    ->relationship('region', 'name')
                    ->required(),
                DatePicker::make('release_year')
                    ->label('Release')
                    ->closeOnDateSelection()
                    ->minDate('1985-01-01')
                    ->maxDate('1999-01-01')
                    ->format('Y-m-d'),
                TextInput::make('game_code'),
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
                TextColumn::make('platform.company.name')
                    ->label('Company')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('platform.name')
                    ->label('Platform')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('region.name')
                    ->label('Region')
                    ->sortable()
                    ->searchable(),
                IconColumn::make('is_exclusive')
                    ->label('Exclusive')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle'),
                TextColumn::make('release_year')
                    ->label('Release')
                    ->searchable(),
                TextColumn::make('game_code')
                    ->label('Game Code')
                    ->searchable()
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
