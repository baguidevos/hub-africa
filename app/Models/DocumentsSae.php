<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentsSae extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type_document_sae_id',
        'titre_document',
        'chemin_document',
        'lien_drive',
    ];

    public function typeDocumentSae(): BelongsTo
    {
        return $this->belongsTo(TypeDocumentSae::class);
    }
}
