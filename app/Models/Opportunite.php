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
        'titre',
        'sae_id',
        'user_id',
        'contenu',
    ];

    public function sae(): BelongsTo
    {
        return $this->belongsTo(Sae::class);
    }

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
