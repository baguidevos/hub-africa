<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PostCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'sae_id'];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function sae(): BelongsTo
    {
        return $this->belongsTo(Sae::class);
    }
}
