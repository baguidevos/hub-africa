<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Notifications\Notifiable;

class Entrepreneur extends Authenticatable implements FilamentUser, HasName, CanResetPassword
{
    use HasFactory, Notifiable, SoftDeletes;

    //    protected $fillable = [
    //        'user_id',
    //    ];

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'indicatif' => \App\Enums\IndicatifEnum::class,
        'pays_residence' => \App\Enums\PaysEnum::class,
        'statut_approbation' => 'boolean',
    ];

    // Relations
    public function demandesAccompagnement(): HasMany
    {
        return $this->hasMany(DemandeAccompagnement::class);
    }

    /**
     * Relation indirecte : Un entrepreneur a plusieurs évaluations via ses demandes
     */
    public function evaluations(): HasManyThrough
    {
        return $this->hasManyThrough(
            Notation::class,
            DemandeAccompagnement::class
        );
    }

    public function accompagnementsActifs(): HasMany
    {
        return $this->hasMany(AccompagnementActif::class);
    }

    public function projet(): HasOne
    {
        return $this->hasOne(Projet::class);
    }

    public function saes(): BelongsToMany
    {
        return $this->belongsToMany(Sae::class, 'sae_entrepreneur', 'entrepreneur_id', 'sae_id')
            ->withPivot(['rejoint_le'])->withTimestamps();
    }

    public function sae(): BelongsTo
    {
        return $this->belongsTo(Sae::class, 'sae_id', 'id');
    }

    public function requestedSae(): BelongsTo
    {
        return $this->belongsTo(Sae::class, 'requested_sae_id');
    }

    //    public function lastSae()
    //    {
    //        return $this->belongsToMany(Sae::class)->latest();
    //    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function getFilamentName(): string
    {
        return "{$this->nom} {$this->prenom}";
    }
    //    public function getFilamentAvatarUrl(): string
    //    {
    //        return $this->avatar_url;
    //    }

    /**
     * Accesseur pour le nom complet
     */
    public function getNomCompletAttribute(): string
    {
        return $this->nom . '_' . $this->prenom;
    }

    /**
     * Accesseur pour les initiales
     */
    public function getInitialesAttribute(): string
    {
        return substr($this->prenom, 0, 1) . substr($this->nom, 0, 1);
    }

    /**
     * Scope pour filtrer par pays
     */
    public function scopeByPays($query, $pays)
    {
        return $query->where('pays_residence', $pays);
    }

    /**
     * Scope pour filtrer par profession
     */
    public function scopeByProfession($query, $profession)
    {
        return $query->where('profession', 'like', '%' . $profession . '%');
    }

    // Méthodes de logique métier pour les règles de validation

    /**
     * Vérifie si l'entrepreneur a déjà une demande non refusée
     */
    public function aDemandeNonRefusee(): bool
    {
        return $this->demandesAccompagnement()
            ->nonRefusees()
            ->exists();
    }

    /**
     * Vérifie si l'entrepreneur a un accompagnement en cours
     */
    public function aAccompagnementEnCours(): bool
    {
        return $this->accompagnementsActifs()
            ->enCours()
            ->exists();
    }

    /**
     * Vérifie si l'entrepreneur peut faire une nouvelle demande
     */
    public function peutFaireNouvelleDemande(): bool
    {
        // Ne peut pas faire de demande s'il a déjà une demande non refusée
        if ($this->aDemandeNonRefusee()) {
            return false;
        }

        // Ne peut pas faire de demande s'il a un accompagnement en cours
        if ($this->aAccompagnementEnCours()) {
            return false;
        }

        return true;
    }

    /**
     * Récupère l'accompagnement en cours s'il existe
     */
    public function accompagnementEnCours(): ?AccompagnementActif
    {
        return $this->accompagnementsActifs()
            ->enCours()
            ->first();
    }

    /**
     * Récupère les demandes en attente
     */
    public function demandesEnAttente(): HasMany
    {
        return $this->demandesAccompagnement()
            ->where('statut', 'en_attente');
    }

    /**
     * Récupère la première demande en attente sans formulaire rempli
     */
    public function aPendingFormulaire(): ?DemandeAccompagnement
    {
        return $this->demandesAccompagnement()
            ->enAttente()
            ->whereDoesntHave('formResponse')
            ->first();
    }

    /**
     * Vérifie si l'entrepreneur doit remplir un formulaire
     */
    public function doitRemplirUnFormulaire(): bool
    {
        return $this->aPendingFormulaire() !== null;
    }

    protected static function booted()
    {
        static::deleting(function (Entrepreneur $entrepreneur) {
            // Delete DemandeAccompagnements
            $entrepreneur->demandesAccompagnement()->each(function (DemandeAccompagnement $demande) {
                $demande->delete();
            });

            // Delete AccompagnementActifs
            $entrepreneur->accompagnementsActifs()->each(function (AccompagnementActif $accompagnement) {
                $accompagnement->delete();
            });

            // Delete Projet
            if ($entrepreneur->projet) {
                $entrepreneur->projet->delete();
            }

            // Detach SAEs
            $entrepreneur->saes()->detach();
        });
    }
}
