<?php

namespace App\Models;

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
        'programme_accompagnement_id',
        'statut_demande',
        'feedback',
        'commentaire'
    ];

    public function entrepreneur(): BelongsTo
    {
        return $this->belongsTo(Entrepreneur::class);
    }

    public function programmeAccompagnement(): BelongsTo
    {
        return $this->belongsTo(ProgrammeAccompagnement::class, 'programme_accompagnement_id')
//            ->whereHas('sae')
//            ->where('sae_id', Auth::guard('entrepreneur')->user()->saes->last()->id)
            ;
    }

    protected function casts(): array
    {
        return [
            'statut_demande' => StatutDemandeEnum::class,
        ];
    }
}
