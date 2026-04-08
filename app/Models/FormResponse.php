<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class FormResponse extends Model
{
    protected $fillable = [
        'uuid',
        'form_id',
        'entrepreneur_id',
        'demande_accompagnement_id',
        'responses_data',      // ✅ JSON
        'metadata',           // ✅ JSON
        'respondent_email',
        'respondent_name',
        'ip_address',
        'user_agent',
        'completion_time',
        'is_complete',
        'submitted_at',
    ];

    protected $casts = [
        'responses_data' => 'array',    // ✅ Cast JSON automatique
        'metadata' => 'array',         // ✅ Cast JSON automatique
        'is_complete' => 'boolean',
        'submitted_at' => 'datetime',
        'completion_time' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
            if (empty($model->submitted_at)) {
                $model->submitted_at = now();
            }
        });
    }

    // =====================
    // RELATIONS
    // =====================

    public function form(): BelongsTo
    {
        return $this->belongsTo(Form::class);
    }

    public function entrepreneur(): BelongsTo
    {
        return $this->belongsTo(Entrepreneur::class);
    }

    public function demandeAccompagnement(): BelongsTo
    {
        return $this->belongsTo(DemandeAccompagnement::class);
    }

    // =====================
    // ACCESSORS
    // =====================

    /**
     * Récupérer les réponses formatées avec les libellés des champs
     */
    public function getFormattedAnswersAttribute(): array
    {
        $responses = $this->responses_data ?? [];
        $form = $this->form;
        $formatted = [];

        foreach ($form->fields as $field) {
            $fieldId = $field['id'];
            $value = $responses[$fieldId] ?? null;

            if ($value !== null) {
                $formatted[$field['label']] = $this->formatFieldValue($field, $value);
            }
        }

        return $formatted;
    }

    /**
     * Formater une valeur selon le type de champ
     */
    private function formatFieldValue(array $field, $value): string
    {
        switch ($field['type']) {
            case 'checkbox':
                return is_array($value) ? implode(', ', $value) : (string) $value;

            case 'date':
                try {
                    return Carbon::parse($value)->format('d/m/Y');
                } catch (\Exception $e) {
                    return (string) $value;
                }

            case 'datetime':
                try {
                    return Carbon::parse($value)->format('d/m/Y H:i');
                } catch (\Exception $e) {
                    return (string) $value;
                }

            case 'select':
            case 'radio':
                // Chercher le libellé correspondant à la valeur
                $options = $field['options'] ?? [];
                $option = collect($options)->firstWhere('value', $value);

                return $option['label'] ?? (string) $value;

            default:
                return (string) $value;
        }
    }

    /**
     * Récupérer une réponse spécifique
     */
    public function getResponse(string $fieldId)
    {
        return $this->responses_data[$fieldId] ?? null;
    }

    /**
     * Vérifier si une réponse existe pour un champ
     */
    public function hasResponse(string $fieldId): bool
    {
        return isset($this->responses_data[$fieldId]);
    }

    /**
     * Récupérer les métadonnées avec valeurs par défaut
     */
    public function getMetadataWithDefaults(): array
    {
        return array_merge([
            'start_time' => null,
            'completion_time' => $this->completion_time,
            'browser' => null,
            'platform' => null,
            'screen_resolution' => null,
            'referrer' => null,
            'language' => null,
        ], $this->metadata ?? []);
    }

    /**
     * Calculer le temps de completion formaté
     */
    public function getFormattedCompletionTimeAttribute(): string
    {
        if (! $this->completion_time) {
            return 'Non disponible';
        }

        $minutes = intval($this->completion_time / 60);
        $seconds = $this->completion_time % 60;

        if ($minutes > 0) {
            return sprintf('%dm %02ds', $minutes, $seconds);
        }

        return sprintf('%ds', $seconds);
    }
}
