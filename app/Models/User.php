<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\TypeUserEnum;
use App\Models\DemandeCoach;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use function PHPUnit\Framework\matches;

class User extends Authenticatable implements FilamentUser, CanResetPassword
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    //    protected $fillable = [
    //        'name',
    //        'email',
    //        'password',
    //    ];

    protected $guarded = [];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'statut_approbation' => 'boolean',
            'indicatif' => \App\Enums\IndicatifEnum::class,
        ];
    }


    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'saes' && $this->isResponsable()) {
            return true;
        }

        if ($panel->getId() === 'admin') {
            return false;
        }

        if ($panel->getId() === 'coachs' && $this->isCoach()) {
            return true;
        }
        if ($panel->getId() === 'partanaire') {
            return false;
        }
        if ($panel->getId() === 'entrepreneur') {
            return false;
        }

        return false;
    }

    //    public function getPanel()
    //    {
    //        return matches()
    //    }

    public function typeUser(): BelongsTo
    {
        return $this->belongsTo(TypeUser::class);
    }

    public function sae(): BelongsTo
    {
        return $this->belongsTo(Sae::class);

    }

    public function requestedSae(): BelongsTo
    {
        return $this->belongsTo(Sae::class, 'requested_sae_id');
    }


    public function projets(): BelongsToMany
    {
        return $this->belongsToMany(Projet::class, 'projet_user', 'user_id', 'projet_id')->withPivot(['id']);
    }

    public function demandesCoach(): HasMany
    {
        return $this->hasMany(DemandeCoach::class, 'coach_id');
    }

    // SAEs secondaires (nouvelles relations)
    public function saesSecondaires()
    {
        return $this->belongsToMany(Sae::class)
            ->withPivot(['role', 'date_debut', 'date_fin', 'is_active'])
            ->withTimestamps();
    }

    // SAEs secondaires actives uniquement
    public function saesSecondairesActives()
    {
        return $this->saesSecondaires()
            ->wherePivot('is_active', true);
    }

    // TOUTES les SAEs (principale + secondaires)
    public function toutesLesSaes()
    {
        $principale = $this->sae ? collect([$this->sae]) : collect();
        $secondaires = $this->saesSecondaires()->wherePivot('is_active', true)->get();

        return $principale->concat($secondaires)->unique('id');
    }

    public function getRoleDansSae($saeId): ?string
    {
        if ($this->sae_id == $saeId) {
            return 'principal'; // ou depuis type_user
        }

        $pivot = $this->saesSecondaires()
            ->where('sae_id', $saeId)
            ->first()?->pivot;

        return $pivot?->role;
    }

    // public function opportunites(): HasMany
    // {
    //     return $this->hasMany(Opportunite::class);
    // }


    /**
     * les methodes pour de la logique metier
     */
    public function isAdmin(): bool
    {
        return $this->typeUser->libelle === TypeUserEnum::Admin->value;
    }

    public function isResponsable(): bool
    {
        return $this->typeUser->libelle === TypeUserEnum::Responsable->value;
    }

    public function isCoach(): bool
    {
        return $this->typeUser->libelle === TypeUserEnum::Coach->value;
    }

    public function isEntrepreneur(): bool
    {
        return $this->typeUser->libelle === TypeUserEnum::Entrepreneur->value;
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function isApproved(): bool
    {
        return $this->statut_approbation;
    }

    // Vérifier si appartient à une SAE (principale ou secondaire)
    public function appartientASae($saeId): bool
    {
        return $this->sae_id == $saeId
            || $this->saesSecondaires()->where('sae_id', $saeId)->exists();
    }

    public function isInSae(Sae $sae): bool
    {
        return $this->sae_id === $sae->id;
    }


    public function isInAnySae(): bool
    {
        return $this->sae_id !== null;
    }

    public function getFilamentName(): string
    {
        return $this->prenom . ' ' . $this->name;
    }
}
