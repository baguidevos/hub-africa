<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReponseFormulaire extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'reponse_prog_accomp';

    protected $fillable = [
        'formulaire_id',
        'entrepreneur_id',
        'reponses',
    ];

    public function formulaire(): BelongsTo
    {
        return $this->belongsTo(Formulaire::class);
    }

    public function entrepreneur(): BelongsTo
    {
        return $this->belongsTo(Entrepreneur::class);
    }

    protected function casts(): array
    {
        return [
            'reponses' => 'array',
        ];
    }
}
