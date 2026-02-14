<?php

namespace App\Models;

use App\Enums\StatutAccompagnementActifEnum;
use App\Enums\StatutDemandeEnum;
use Filament\Panel\Concerns\HasNotifications;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class DemandeAccompagnement extends Model
{
    use HasFactory, SoftDeletes, HasNotifications;

    protected $fillable = [
        'entrepreneur_id',
        'sae_id',
        'programme_accompagnement_id',
        'statut_demande',
        'date_demande',
        'commentaire'
    ];

    protected $casts = [
        'date_demande' => 'datetime',
        'statut' => StatutDemandeEnum::class
    ];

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
        return $this->belongsTo(ProgrammeAccompagnement::class, )
            //            ->whereHas('sae')
//            ->where('sae_id', Auth::guard('entrepreneur')->user()->saes->last()->id)
        ;
    }

    public function notation()
    {
        return $this->hasOne(Notation::class);
    }

    public function formResponse()
    {
        return $this->hasOne(FormResponse::class);
    }

    // Scopes
    public function scopeNonRefusees($query)
    {
        return $query->where('statut_demande', '!=', StatutDemandeEnum::Refuse->value);
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut_demande', StatutDemandeEnum::En_Attente->value);
    }

    public function scopeAcceptees($query)
    {
        return $query->where('statut_demande', StatutDemandeEnum::Accepte->value);
    }

    // Méthodes de logique métier
    public function estRefusee(): bool
    {
        return $this->statut === StatutDemandeEnum::Refuse;
    }

    public function estAcceptee(): bool
    {
        return $this->statut === StatutDemandeEnum::Accepte;
    }

    public function estEnAttente(): bool
    {
        return $this->statut === StatutDemandeEnum::En_Attente;
    }

    /**
     * Vérifie si le formulaire lié à cette demande a été rempli
     */
    public function aRempliLeFormulaire(): bool
    {
        return $this->formResponse()->exists();
    }

    protected static function booted()
    {
        static::deleting(function ($demande) {
            if ($demande->notation) {
                $demande->notation->delete();
            }

            if ($demande->formResponse) {
                $demande->formResponse->delete();
            }
        });
    }
}
