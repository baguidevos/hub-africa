<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TypeDocumentSae extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'libelle',
        'sae_id',
    ];

    public function documents(): HasMany
    {
        return $this->hasMany(DocumentsSae::class);
    }

    public function sae(): BelongsTo
    {
        return $this->belongsTo(Sae::class);
    }
}
