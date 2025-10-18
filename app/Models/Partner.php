<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Partner extends Model
{
    protected $fillable = ['name', 'website'];

    public function games(): MorphToMany
    {
        return $this->morphedByMany(Game::class, 'partnerable')
            ->withPivot('role');
    }
}
