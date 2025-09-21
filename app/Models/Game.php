<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    public $fillable = [
        'title',
        'description',
        'slug',
        'number_of_players',
        'release_year',
        'age_rating'
    ];

    public function releases(): HasMany
    {
        return $this->hasMany(GameRelease::class);
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'game_genre');
    }

    public function developers(): BelongsToMany
    {
        return $this->belongsToMany(Developer::class, 'game_developer');
    }
}
