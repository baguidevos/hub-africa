<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TypeLivrableEntrepreneur extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'libelle',
        'est_obligatoire',
        'sae_id', 
        'note_max',
        'note_min_validation',
        'niveau_concerne',
    ];

    protected $casts = [
        'est_obligatoire' => 'boolean',
        'niveau_concerne' => NiveauAccompagnementEnum::class,
    ];

    public function sae(): BelongsTo
    {
        return $this->belongsTo(Sae::class);
    }

    public function livrables(): HasMany
    {
        return $this->hasMany(LivrableProjet::class);
    }

    protected function casts(): array
    {
        return [
            'est_obligatoire' => 'boolean',
        ];
    }
}
