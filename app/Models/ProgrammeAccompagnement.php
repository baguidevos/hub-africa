<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProgrammeAccompagnement extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'programme_accompagnements';

    protected $fillable = [
        'sae_id',
        'form_id',
        'date_debut',
        'date_fin',
        'debut_inscription',
        'fin_inscription',
        'nom_du_programme',
        'description_du_programme',
        'etat_de_fermeture',
    ];

    public function sae(): BelongsTo
    {
        return $this->belongsTo(Sae::class);
    }

    public function demandeAccompagnement()
    {
        return $this->hasMany(DemandeAccompagnement::class);
    }

    public function projets(): BelongsToMany
    {
        return $this->belongsToMany(Projet::class, 'projet_programme', 'programme_accompagnement_id', 'projet_id');
    }

    public function form(): BelongsTo
    {
        return $this->belongsTo(Form::class);
    }

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'debut_inscription' => 'date',
            'fin_inscription' => 'date',
            'etat_de_fermeture' => 'boolean',
        ];
    }
}
