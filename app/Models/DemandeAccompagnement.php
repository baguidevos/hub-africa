<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DemandeAccompagnement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'entrepreneur_id',
        'programme_accompagnement_id',
        'statut_acceptation',
    ];

    public function entrepreneur(): BelongsTo
    {
        return $this->belongsTo(Entrepreneur::class);
    }

    public function programmeAccompagnement(): BelongsTo
    {
        return $this->belongsTo(Sae::class, 'programme_accompagnement_id');
    }

    protected function casts(): array
    {
        return [
            'statut_acceptation' => 'boolean',
        ];
    }
}
