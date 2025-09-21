<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Developer extends Model
{
    protected $fillable = [
        'name'
    ];

    public function releases(): BelongsToMany
    {
        return $this->belongsToMany(GameRelease::class, 'game_release_developer', 'developer_id', 'game_release_id');
    }
}
