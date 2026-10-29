<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Danger extends Model
{
    protected $fillable = ['niveau'];

    public function yokais(): HasMany
    {
        return $this->hasMany(Yokai::class);
    }
}
