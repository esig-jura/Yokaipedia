<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pays extends Model
{
    protected $table = 'pays';

    protected $fillable = ['nom', 'info', 'nombre_habitants'];

    public function yokais(): HasMany
    {
        return $this->hasMany(Yokai::class);
    }
}
