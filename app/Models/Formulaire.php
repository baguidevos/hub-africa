<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Formulaire extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'titre_formulaire',
        'description',
        'image',
        'fichiers',
        'statut_archivage',
        'corps',
        'sections',
        'sae_id',
    ];

    protected $casts = [
        'corps' => 'array',
        'corps' => 'array',
        'sections' => 'array',
    ];

    public function programmeAccompagnement(): HasMany
    {
        return $this->hasMany(ProgrammeAccompagnement::class);
    }

    public function sea(): BelongsTo
    {
        return $this->belongsTo(Sae::class,);
    }

    protected function casts(): array
    {
        return [
            'fichiers' => 'array',
            'statut_archivage' => 'boolean',
        ];
    }
}
