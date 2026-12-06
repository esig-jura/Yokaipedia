<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pays extends Model
{
    protected $table = 'pays';

    protected $fillable = ['nom', 'code', 'info', 'nombre_habitants'];

    public function yokais(): HasMany
    {
        return $this->hasMany(Yokai::class);
    }
}
