<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sae extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_sae',
        'nom_universite',
        'email_sae',
        'logo',
        'vision',
        'mission',
        'objectifs',
        'services',
        'description',
    ];

    public function typeSaes(): BelongsToMany
    {
        return $this->belongsToMany(TypeSae::class, 'sae_type_sae', 'sae_id', 'type_sae_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
    public function entrepreneurs2(): HasMany
    {
        return $this->hasMany(Entrepreneur::class);
    }

    public function formulaire() : HasOne
    {
      return $this->hasOne(Formulaire::class);
    }

    public function entrepreneurs(): BelongsToMany
    {
        return $this->belongsToMany(Entrepreneur::class, 'sae_entrepreneur', 'sae_id', 'entrepreneur_id')
            ->withPivot(['rejoint_le'])
            ->withTimestamps();
    }
}
