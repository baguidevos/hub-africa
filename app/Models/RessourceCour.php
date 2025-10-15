<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RessourceCour extends Model
{
    use HasFactory;

    protected $fillable = [
        'chemin_de_la_ressource',
        'lien_drive_de_la_ressource',
        'type_de_la_ressource',
        'cour_id',
    ];

    public function cour(): BelongsTo
    {
        return $this->belongsTo(Cour::class, );
    }

    public function getCheminDeLaRessourceAttribute(): ?string
    {
        return $this->attributes['chemin_de_la_ressource'] ? asset('storage/'.$this->attributes['chemin_de_la_ressource']) : null;
    }
}
