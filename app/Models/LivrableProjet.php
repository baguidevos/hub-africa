<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LivrableProjet extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type_livrable_entrepreneur_id',
        'projet_id',
        'titre_livrable',
        'chemin_livrable',
        'lien_drive',
        'statut',
        'commentaire_evaluation',
        'note',
    ];

    protected $casts = [
        'statut' => \App\Enums\StatutLivrableEnum::class,
    ];

    public function entrepreneur(): BelongsTo
    {
        return $this->belongsTo(Entrepreneur::class);
    }

    public function projet(): BelongsTo
    {
        return $this->belongsTo(Projet::class);
    }

    public function typeProjet(): BelongsTo
    {
        return $this->belongsTo(TypeLivrableEntrepreneur::class);
    }
}
