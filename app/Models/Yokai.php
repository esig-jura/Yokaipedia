<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Yokai extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'description', 'image_url', 'faiblesse', 'pays_id', 'danger_id'];

    public function pays(): BelongsTo
    {
        return $this->belongsTo(Pays::class);
    }

    public function danger(): BelongsTo
    {
        return $this->belongsTo(Danger::class);
    }
}
