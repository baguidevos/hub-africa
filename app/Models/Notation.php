<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notation extends Model
{
    protected $guarded = [];

    public function demandeAccompagnement()
    {
        return $this->belongsTo(DemandeAccompagnement::class);
    }

     /**
     * Relation indirecte : Une évaluation appartient à un entrepreneur via la demande
     */
    public function entrepreneur(): BelongsTo
    {
        return $this->demandeAccompagnement()->entrepreneur();
    }
}
