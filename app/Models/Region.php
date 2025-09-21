<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    public $fillable = [
        'title'
    ];

    public function releases(): HasMany
    {
        return $this->hasMany(GameRelease::class);
    }
}
