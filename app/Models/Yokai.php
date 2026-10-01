<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Yokai extends Model
{
    protected $fillable = [
        'nom',
        'description',
        'image_url',
        'faiblesse',
    ];
}
