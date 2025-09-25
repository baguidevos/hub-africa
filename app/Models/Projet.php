<?php

namespace App\Models;

use App\Enums\NiveauAccompagnementEnum;
use App\Enums\TypeUserEnum;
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

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'projet_user', 'projet_id', 'user_id')
            ->where('type_user_id', '=', TypeUser::whereLibelle(TypeUserEnum::Coach)->first()?->id);
    }

    public function livrables(): HasMany
    {
        return $this->hasMany(LivrableProjet::class);
    }

    public function saes()
    {
        return $this->belongsToMany(Sae::class, 'projet_sae',);
    }

    public function programmeAccompagnements(): BelongsToMany
    {
        return $this->belongsToMany(ProgrammeAccompagnement::class,
            'projet_prog_accomp',
            'projet_id',
            'programme_accompagnement_id'
        )
            ->as('accompagnement');
    }

    protected function casts(): array
    {
        return [
            'niveau_accompagnement' => NiveauAccompagnementEnum::class,
        ];
    }
}
