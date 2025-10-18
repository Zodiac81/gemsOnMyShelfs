<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Game extends Model
{
    public $fillable = [
        'title',
        'description',
        'slug',
        'number_of_players',
        'age_rating'
    ];

    public function releases(): HasMany
    {
        return $this->hasMany(GameRelease::class);
    }

    public function partners(): MorphToMany
    {
        return $this->morphToMany(Partner::class, 'partnerable')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function developers()
    {
        return $this->partners()
            ->wherePivot('role', 'developer');
    }

    public function publishers()
    {
        return $this->partners()
            ->wherePivot('role', 'publisher');
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'game_genre');
    }

    public function platforms(): BelongsToMany
    {
        return $this->belongsToMany(Platform::class, 'game_releases');
    }

}
