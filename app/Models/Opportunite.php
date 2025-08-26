<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Opportunite extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sae_id',
        'contenu',
    ];

    public function sae(): BelongsTo
    {
        return $this->belongsTo(Sae::class);
    }
}
