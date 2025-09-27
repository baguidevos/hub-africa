<?php

namespace App\Models;

use App\Enums\NiveauAccompagnementEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cour extends Model
{
    use HasFactory;

    protected $table = 'cours';

    protected $fillable = [
        'nom_du_cours',
        'resume_du_cours',
        'sae_id',
        'est_public',
        'lien_video',
        'etape_accompagnement',
    ];

    protected function casts(): array
    {
        return [
//            'ressources_du_cours' => 'array',
            'est_public' => 'boolean',
            'etape_accompagnement' => NiveauAccompagnementEnum::class
        ];
    }

    public function ressources(): HasMany
    {
        return $this->hasMany(RessourceCour::class, 'cour_id', 'id');
    }

    public function sae()
    {
        return $this->belongsTo(Sae::class);

    }
}
