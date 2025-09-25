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
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'statut' => EvenementStatusEnum::class,
    ];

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
