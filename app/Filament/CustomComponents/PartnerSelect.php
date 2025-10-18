<?php

namespace App\Filament\CustomComponents;

use Filament\Forms\Components\Select;

class PartnerSelect extends Select
{
    protected string $role;

    public function role(string $role): static
    {
        $this->role = $role;

        return $this;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->multiple()
            ->searchable()
            ->preload()
            ->saveRelationshipsUsing(null)
            ->afterStateUpdated(function ($state, $set, $livewire) {
                if (! isset($this->role)) {
                    throw new \RuntimeException('PartnerSelect requires a role() to be defined.');
                }

                $game = $livewire->getRecord();
                $role = $this->role;

                $current = $game->partners()
                    ->wherePivot('role', $role)
                    ->pluck('partner_id')
                    ->toArray();

                $state = $state ?? [];

                $toDetach = array_diff($current, $state);
                $toAttach = array_diff($state, $current);

                if (!empty($toDetach)) {
                    $game->partners()
                        ->wherePivot('role', $role)
                        ->detach($toDetach);
                }

                foreach ($toAttach as $partnerId) {
                    $game->partners()->attach($partnerId, ['role' => $role]);
                }
            });
    }
}
