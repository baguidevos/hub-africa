<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentsSae extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function typeDocumentSae(): BelongsTo
    {
        return $this->belongsTo(TypeDocumentSae::class, 'type_document_sae_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sae(): BelongsTo
    {
        return $this->belongsTo(Sae::class);
    }
}
