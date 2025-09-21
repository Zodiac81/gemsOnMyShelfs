<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Publisher extends Model
{
    protected $fillable = [
        'name'
    ];

    public function releases(): BelongsToMany
    {
        return $this->belongsToMany(GameRelease::class);
    }
}
