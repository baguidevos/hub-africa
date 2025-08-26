<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DemandeAccompagnment extends Model
{
    use HasFactory, SoftDeletes;

    public function entrepreneur(): BelongsTo
    {
        return $this->belongsTo(Entrepreneur::class);
    }

    public function programmeAccompagnement(): BelongsTo
    {
        return $this->belongsTo(ProgrammeAccompagnement::class);
    }

    protected function casts(): array
    {
        return [
            'statut_acceptation' => 'boolean',
        ];
    }
}
