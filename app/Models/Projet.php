<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Projet extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function entrepreneur(): BelongsTo
    {
        return $this->belongsTo(Entrepreneur::class);
    }

    public function livrables(): HasMany
    {
        return $this->hasMany(LivrableProjet::class);
    }

    public function programmeAccompagnements(): BelongsToMany
    {
        return $this->belongsToMany(ProgrammeAccompagnement::class,
            'projet_prog_accomp',
            'projet_id',
            'programme_accompagnement_id')
            ->as('accompagnement');
    }
}
