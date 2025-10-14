<?php

namespace App\Models;

use App\Enums\StatutAccompagnementActifEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccompagnementActif extends Model
{
    protected $fillable = [
        'entrepreneur_id',
        'sae_id',
        'programme_accompagnement_id',
        'date_debut',
        'date_fin_prevue',
        'date_fin_reelle',
        'statut'
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin_prevue' => 'datetime',
        'date_fin_reelle' => 'datetime',
        'statut' => 'string'
    ];

    /**
     * ==============
     * Realtioions
     * ==============
     */
    /**
     * @return BelongsTo
     */
    public function entrepreneur(): BelongsTo
    {
        return $this->belongsTo(Entrepreneur::class);
    }

    public function sae(): BelongsTo
    {
        return $this->belongsTo(Sae::class);
    }

    public function programmeAccompagnement(): BelongsTo
    {
        return $this->belongsTo(ProgrammeAccompagnement::class);
    }

    //====================
    //       Scopes     //
    //====================
    public function scopeEnCours($query)
    {
        return $query->where('statut', StatutAccompagnementActifEnum::En_Cours->value)
                    ->whereNull('date_fin_reelle');
    }

    public function scopeTermines($query)
    {
        return $query->where('statut', StatutAccompagnementActifEnum::Termine->value)
                    ->orWhereNotNull('date_fin_reelle');
    }

    public function scopePourEntrepreneur($query, int $entrepreneurId)
    {
        return $query->where('entrepreneur_id', $entrepreneurId);
    }

    /**
     * **************************
     * Méthodes de logique métier
     * **************************
     */
    public function estEnCours(): bool
    {
        return $this->statut === StatutAccompagnementActifEnum::En_Cours->value && is_null($this->date_fin_reelle);
    }

    public function estTermine(): bool
    {
        return $this->statut === StatutAccompagnementActifEnum::Termine->value || !is_null($this->date_fin_reelle);
    }

    public function terminer(?Carbon $dateFinReelle = null): void
    {
        $this->update([
            'statut' => StatutAccompagnementActifEnum::Termine->value,
            'date_fin_reelle' => $dateFinReelle ?? now()
        ]);
    }
}
