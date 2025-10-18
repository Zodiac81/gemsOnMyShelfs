<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameRelease extends Model
{
    public $fillable = [
        'alt_title',
        'released_at',
        'catalog_number',
        'game_id',
        'platform_id',
        'region_id',
        'is_exclusive'
    ];

    protected function casts(): array
    {
        return [
            'is_exclusive' => 'boolean',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }
}
