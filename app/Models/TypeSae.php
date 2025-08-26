<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TypeSae extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'libelle',
        'description',
    ];

    public function saes(): BelongsToMany
    {
        return $this->belongsToMany(Sae::class, 'sae_type_sae', 'type_sae_id', 'sae_id');
    }
}
