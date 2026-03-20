<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Notifications\Notifiable;

class Partenaire extends Authenticatable implements FilamentUser, HasName, CanResetPassword
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
        'pays' => \App\Enums\PaysEnum::class,
    ];

    /**
     * Détermine si le partenaire peut accéder au panel Filament
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // Vérifier que le panel est le panel partenaire
        if ($panel->getId() !== 'partenaire') {
            return false;
        }

        // Vérifier que le compte est actif
        return $this->is_active;
    }

    /**
     * Obtenir le nom pour Filament
     */
    public function getFilamentName(): string
    {
        return "{$this->nom} {$this->prenom}";
    }

    /**
     * Accesseur pour le nom complet
     */
    public function getNomCompletAttribute(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    /**
     * Accesseur pour les initiales
     */
    public function getInitialesAttribute(): string
    {
        return strtoupper(substr($this->prenom, 0, 1) . substr($this->nom, 0, 1));
    }

    /**
     * Scope pour filtrer les partenaires actifs
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope pour filtrer les partenaires vérifiés
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    /**
     * Scope pour filtrer par type de partenaire
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type_partenaire', $type);
    }

    /**
     * Scope pour filtrer par secteur d'activité
     */
    public function scopeBySecteur($query, string $secteur)
    {
        return $query->where('secteur_activite', $secteur);
    }

    /**
     * Scope pour filtrer par pays
     */
    public function scopeByPays($query, string $pays)
    {
        return $query->where('pays', $pays);
    }
}
