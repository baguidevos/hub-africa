<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Form extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'sae_id',
        'user_id',
        'title',
        'description',
        'corps_formulaire',    // ✅ JSON
        'settings',            // ✅ JSON
        'theme',              // ✅ JSON
        'is_active',
        'allow_multiple_responses',
        'collect_email',
        'require_login',
        'closes_at',
        'user_id',
    ];

    protected $casts = [
        'corps_formulaire' => 'array',  // ✅ Cast automatique JSON -> Array
        'settings' => 'array',          // ✅ Cast automatique JSON -> Array
        'theme' => 'array',             // ✅ Cast automatique JSON -> Array
        'is_active' => 'boolean',
        'allow_multiple_responses' => 'boolean',
        'collect_email' => 'boolean',
        'require_login' => 'boolean',
        'closes_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    // =====================
    // RELATIONS
    // =====================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(FormResponse::class);
    }

    public function programmeAccompagnement(): HasOne
    {
        return $this->hasOne(ProgrammeAccompagnement::class);
    }

    public function sae(): BelongsTo
    {
        return $this->belongsTo(Sae::class);
    }

    // =====================
    // ACCESSORS & MUTATORS
    // =====================

    /**
     * Récupérer les champs triés par ordre (à plat)
     */
    public function getFieldsAttribute(): Collection
    {
        return $this->getAllFields();
    }

    /**
     * Récupérer le nombre de champs
     */
    public function getFieldsCountAttribute(): int
    {
        return $this->fields->count();
    }

    /**
     * Récupérer le nombre de réponses
     */
    //    public function getResponsesCountAttribute(): int
    //    {
    //        return $this->responses()->count();
    //    }

    // =====================
    // MÉTHODES UTILITAIRES
    // =====================

    /**
     * Vérifier si le formulaire est actif
     */
    public function isActive(): bool
    {
        return $this->is_active &&
            ($this->closes_at === null || $this->closes_at->isFuture());
    }

    /**
     * 🔍 Scope pour récupérer les formulaires actifs et encore ouverts
     */
    public function scopeActifsOuverts($query)
    {
        return $query
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('closes_at')
                    ->orWhere('closes_at', '>', now());
            });
    }

    /**
     * Récupérer tous les champs à plat (en ignorant les sections)
     */
    public function getAllFields(): Collection
    {
        $corps = $this->corps_formulaire ?? [];
        $allFields = [];

        foreach ($corps as $block) {
            // Structure avec sections
            if ($block['type'] === 'section' && isset($block['data']['fields_definition'])) {
                foreach ($block['data']['fields_definition'] as $fieldBlock) {
                    $field = $fieldBlock['data'] ?? [];
                    $field['type'] = $fieldBlock['type'];
                    $allFields[] = $field;
                }
            }
            // Structure plate
            elseif (isset($block['data']['id'])) {
                $field = $block['data'];
                $field['type'] = $block['type'];
                $allFields[] = $field;
            }
        }

        return collect($allFields);
    }

    /**
     * Ajouter un champ au formulaire
     */
    public function addField(array $fieldData): self
    {
        $fields = $this->corps_formulaire ?? [];

        // Générer un ID unique si non fourni
        $fieldData['id'] = $fieldData['id'] ?? 'field_'.uniqid();
        $fieldData['order'] = $fieldData['order'] ?? count($fields);

        $fields[] = $fieldData;
        $this->update(['corps_formulaire' => $fields]);

        return $this;
    }

    /**
     * Mettre à jour un champ
     */
    public function updateField(string $fieldId, array $updates): self
    {
        $fields = collect($this->corps_formulaire ?? []);

        $fields = $fields->map(function ($field) use ($fieldId, $updates) {
            if ($field['id'] === $fieldId) {
                return array_merge($field, $updates);
            }

            return $field;
        });

        $this->update(['corps_formulaire' => $fields->all()]);

        return $this;
    }

    /**
     * Supprimer un champ
     */
    public function removeField(string $fieldId): self
    {
        $fields = collect($this->corps_formulaire ?? []);
        $filtered = $fields->filter(fn ($field) => $field['id'] !== $fieldId);

        $this->update(['corps_formulaire' => $filtered->values()->all()]);

        return $this;
    }

    /**
     * Réorganiser les champs
     */
    public function reorderFields(array $fieldOrder): self
    {
        $fields = collect($this->corps_formulaire ?? []);

        $reordered = collect($fieldOrder)->map(function ($fieldId, $index) use ($fields) {
            $field = $fields->firstWhere('id', $fieldId);
            if ($field) {
                $field['order'] = $index;

                return $field;
            }

            return null;
        })->filter()->all();

        $this->update(['corps_formulaire' => $reordered]);

        return $this;
    }

    /**
     * Obtenir un champ par son ID
     */
    public function getField(string $fieldId): ?array
    {
        return collect($this->corps_formulaire ?? [])
            ->firstWhere('id', $fieldId);
    }

    /**
     * Vérifier si un champ existe
     */
    public function hasField(string $fieldId): bool
    {
        return $this->getField($fieldId) !== null;
    }

    /**
     * Récupérer les paramètres avec valeurs par défaut
     */
    public function getSettingsWithDefaults(): array
    {
        return array_merge([
            'confirmation_message' => 'Merci pour votre réponse !',
            'redirect_url' => null,
            'limit_responses' => false,
            'max_responses' => null,
            'send_notification' => false,
            'notification_email' => null,
            'collect_timestamps' => true,
            'shuffle_questions' => false,
            'progress_bar' => true,
            'auto_save' => false,
        ], $this->settings ?? []);
    }

    /**
     * Route key pour utiliser UUID dans les URLs
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
