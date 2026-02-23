<?php

namespace App\Models;

use App\Enums\StatutDemandeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DemandeCoach extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'coach_id',
        'entrepreneur_id',
        'sae_id',
        'programme_accompagnement_id',
        'statut',
        'message_coach',
        'commentaire_responsable',
    ];

    protected $casts = [
        'statut' => StatutDemandeEnum::class,
    ];

    public function coach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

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
}
