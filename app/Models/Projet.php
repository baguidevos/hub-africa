<?php

namespace App\Models;

use App\Enums\NiveauAccompagnementEnum;
use App\Enums\TypeUserEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Projet extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'a_leve_des_fonds' => 'boolean',
        'niveau_accompagnement' => NiveauAccompagnementEnum::class,
        'etape_actuelle' => NiveauAccompagnementEnum::class,
        'montant_levee_fonds' => 'decimal:2',
        'montant_investi' => 'decimal:2',
        'odd' => 'array',
    ];

    public function entrepreneur(): BelongsTo
    {
        return $this->belongsTo(Entrepreneur::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'projet_user', 'projet_id', 'user_id')
            ->where('type_user_id', '=', TypeUser::whereLibelle(TypeUserEnum::Coach)->first()?->id);
    }

    public function livrables(): HasMany
    {
        return $this->hasMany(LivrableProjet::class);
    }

    public function saes()
    {
        return $this->belongsToMany(Sae::class, 'projet_sae');
    }

    public function programmeAccompagnements(): BelongsToMany
    {
        return $this->belongsToMany(
            ProgrammeAccompagnement::class,
            'projet_programme',
            'projet_id',
            'programme_accompagnement_id'
        )
            ->as('accompagnement');
    }

    protected function casts(): array
    {
        return [
            'niveau_accompagnement' => NiveauAccompagnementEnum::class,
        ];
    }

    /**
     * Accesseur pour formater le montant levé
     */
    public function getMontantLeveFormateAttribute(): string
    {
        return number_format($this->montant_levee_fonds, 0, ',', ' ') . ' €';
    }

    /**
     * Accesseur pour formater le montant investi
     */
    public function getMontantInvestiFormateAttribute(): string
    {
        return $this->montant_investi ? number_format($this->montant_investi, 0, ',', ' ') . ' €' : 'N/A';
    }

    /**
     * Scope pour filtrer par domaine
     */
    public function scopeByDomaine($query, $domaine)
    {
        return $query->where('domaine_projet', $domaine);
    }

    /**
     * Scope pour les projets ayant levé des fonds
     */
    public function scopeAvecFonds($query)
    {
        return $query->where('a_leve_des_fonds', true);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->attributes['logo'] ? asset('storage/' . $this->attributes['logo']) : null;
    }

    public function getAfficheUrlAttribute(): ?string
    {
        return $this->attributes['affiche'] ? asset('storage/' . $this->attributes['affiche']) : null;
    }

    /**
     * Récupérer le coach principal du projet
     */
    public function coach()
    {
        return $this->users()->first();
    }

    public function getNextLevel(): ?NiveauAccompagnementEnum
    {
        return match ($this->etape_actuelle) {
            NiveauAccompagnementEnum::Preincubation => NiveauAccompagnementEnum::Incubation,
            NiveauAccompagnementEnum::Incubation => NiveauAccompagnementEnum::Acceleration,
            NiveauAccompagnementEnum::Acceleration => NiveauAccompagnementEnum::Financement,
            default => null,
        };
    }

    public function canMoveToNextLevel($saeId): bool
    {
        if (!$this->getNextLevel()) {
            return false;
        }

        $mandatoryTypes = \App\Models\TypeLivrableEntrepreneur::where('sae_id', $saeId)
            ->where('niveau_concerne', $this->etape_actuelle)
            ->where('est_obligatoire', true)
            ->get();

        foreach ($mandatoryTypes as $type) {
            $livrable = $this->livrables()
                ->where('type_livrable_entrepreneur_id', $type->id)
                ->first();

            if (!$livrable) {
                return false;
            }

            $isValidByStatus = $livrable->statut === \App\Enums\StatutLivrableEnum::Valide;
            $isValidByNote = $livrable->note !== null && $livrable->note >= $type->note_min_validation;

            if (!$isValidByStatus || !$isValidByNote) {
                return false;
            }
        }

        return true;
    }

    // Observer
    protected static function booted()
    {
        static::updating(function ($projet) {
            if ($projet->isDirty('logo')) {
                $oldLogo = $projet->getOriginal('logo');

                if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }

            }

            if ($projet->isDirty('affiche')) {
                $oldAffiche = $projet->getOriginal('affiche');

                if ($oldAffiche && Storage::disk('public')->exists($oldAffiche)) {
                    Storage::disk('public')->delete($oldAffiche);
                }
            }
        });

        static::deleting(function ($projet) {
            // Delete related files
            if ($projet->logo && Storage::disk('public')->exists($projet->logo)) {
                Storage::disk('public')->delete($projet->logo);
            }

            if ($projet->affiche && Storage::disk('public')->exists($projet->affiche)) {
                Storage::disk('public')->delete($projet->affiche);
            }

            // Delete livrables (Let LivrableProjet handle its own file deletion if necessary, or just delete records)
            $projet->livrables()->each(function ($livrable) {
                // If LivrableProjet has file cleanup logic, it should be in its own model.
                // For now we just delete the record.
                $livrable->delete();
            });

            // Detach relationships
            $projet->users()->detach();
            $projet->saes()->detach();
            $projet->programmeAccompagnements()->detach();
        });
    }
}
