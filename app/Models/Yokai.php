<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Yokai extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'description', 'image_url', 'faiblesse', 'wikipedia_titre', 'pays_id', 'danger_id'];
    public function pays(): BelongsTo
    {
        return $this->belongsTo(Pays::class);
    }

    public function danger(): BelongsTo
    {
        return $this->belongsTo(Danger::class);
    }

    // Filtre et trie les yōkais (réutilisé par l'API et par la page de recherche)
    public function scopeRecherche(Builder $query, array $filtres): Builder
    {
        $query
            ->when($filtres['q'] ?? null, function (Builder $q, string $mot) {
                $q->where(function (Builder $q) use ($mot) {
                    $q->where('nom', 'like', "%{$mot}%")
                        ->orWhere('description', 'like', "%{$mot}%")
                        ->orWhere('faiblesse', 'like', "%{$mot}%");
                });
            })
            ->when($filtres['pays'] ?? null, fn (Builder $q, $id) => $q->where('pays_id', $id))
            ->when($filtres['danger'] ?? null, fn (Builder $q, $id) => $q->where('danger_id', $id));

        match ($filtres['tri'] ?? 'nom_asc') {
            'nom_desc' => $query->orderByDesc('nom'),
            'danger_asc' => $query->orderBy('danger_id')->orderBy('nom'),
            'danger_desc' => $query->orderByDesc('danger_id')->orderBy('nom'),
            default => $query->orderBy('nom'),
        };

        return $query;
    }
}
