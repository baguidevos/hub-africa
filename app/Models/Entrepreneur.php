<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Entrepreneur extends Authenticatable implements FilamentUser, HasName
{
    use HasFactory, SoftDeletes, Notifiable;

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
    ];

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
        return $this->belongsTo(Sae::class, 'sae_id', 'id', );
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
        return $this->prenom . ' ' . $this->nom;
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


}
