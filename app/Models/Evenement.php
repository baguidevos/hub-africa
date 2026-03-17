<?php

namespace App\Models;

use App\Enums\EvenementStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Activite;

class Evenement extends Model
{
    use HasFactory;

    protected $fillable = [
        'sae_id',
        'titre',
        'description',
        'date_debut',
        'date_fin',
        'lieu',
        'statut',
        'max_participants',
        'affiche',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'statut' => EvenementStatusEnum::class,
    ];

    // protected static function booted(): void
    // {
    //     static::created(function (Evenement $evenement): void {
    //         // Propager le sae_id aux activités créées avec l'événement
    //         $evenement->activites()->update(['sae_id' => $evenement->sae_id]);
    //     });
    // }

    public function sae(): BelongsTo
    {
        return $this->belongsTo(Sae::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function activites(): HasMany
    {
        return $this->hasMany(Activite::class);
    }
}
