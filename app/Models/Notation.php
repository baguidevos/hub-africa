<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notation extends Model
{
    protected $guarded = [];

    public function demandeAccompagnement()
    {
        return $this->belongsTo(DemandeAccompagnement::class);
    }
}
