<?php

// app/Livewire/FormRenderer.php

namespace App\Livewire;

use App\Models\Form;
use App\Models\FormResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class FormRenderer extends Component
{
    use WithFileUploads;

    // =====================
    // PROPRIÉTÉS
    // =====================

    public Form $form;

    public array $responses = [];

    public bool $submitted = false;

    public array $errors = [];

    public ?string $currentStep = null;

    public int $totalSteps = 1;

    public int $currentStepIndex = 0;

    public array $validationErrors = [];

    // Tracking
    public ?string $startTime = null;

    public array $metadata = [];

    // =====================
    // LIFECYCLE
    // =====================

    public function mount($form): void
    {
        // Charger le formulaire
        // dd($form);
        $this->form = Form::where('uuid', $form->uuid)->firstOrFail();

        // Vérifier si le formulaire est actif
        if (! $this->form->isActive()) {
            abort(404, 'Ce formulaire n\'est plus disponible.');
        }

        // Vérifier les limites de réponses
        if ($this->isResponseLimitReached()) {
            abort(404, 'Ce formulaire a atteint sa limite de réponses.');
        }

        // Initialiser les réponses depuis la structure JSON
        $this->initializeResponses();

        // Démarrer le tracking
        $this->startTracking();
    }

    // Mise à jour du FormRenderer pour supporter les sections

    // Ajouter cette méthode dans la classe FormRenderer
    public function getFieldsBySection(): array
    {
        $sections = [];

        foreach ($this->form->fields as $field) {
            $sectionName = $field['section'] ?? 'general';
            $sections[$sectionName][] = $field;
        }

        // Trier les sections et les champs
        foreach ($sections as &$fields) {
            usort($fields, function ($a, $b) {
                return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
            });
        }

        return $sections;
    }

    public function getSectionTitle(string $sectionKey): string
    {
        $titles = [
            'general' => 'Informations générales',
            'personal' => 'Informations personnelles',
            'contact' => 'Contact',
            'preferences' => 'Préférences',
            'feedback' => 'Commentaires',
            'documents' => 'Documents',
        ];

        return $titles[$sectionKey] ?? ucfirst($sectionKey);
    }

    /**
     * Initialiser les réponses basées sur les champs JSON
     */
    private function initializeResponses(): void
    {
        ds($this->form->fields);
        foreach ($this->form->fields as $field) {
            $fieldId = $field['id'];

            // Initialiser selon le type de champ ✅
            switch ($field['type']) {
                case 'checkbox':
                    $this->responses[$fieldId] = [];
                    break;
                case 'file':
                    $this->responses[$fieldId] = null;
                    break;
                default:
                    $this->responses[$fieldId] = '';
            }
        }
    }

    /**
     * Démarrer le tracking de la session
     */
    private function startTracking(): void
    {
        $this->startTime = now()->toISOString();

        $this->metadata = [
            'start_time' => $this->startTime,
            'browser' => request()->header('User-Agent'),
            'platform' => $this->detectPlatform(),
            'referrer' => request()->header('Referer'),
            'language' => request()->header('Accept-Language'),
            'ip_address' => request()->ip(),
        ];
    }

    // =====================
    // SOUMISSION DU FORMULAIRE
    // =====================

    public function submit(): void
    {
        try {
            // Validation complète ✅
            $this->validateAllFields();

            if (! empty($this->validationErrors)) {
                return;
            }

            // Traitement des réponses ✅
            $processedResponses = $this->processAllResponses();

            // Calculer le temps de completion
            $completionTime = $this->calculateCompletionTime();

            // Extraction des informations du répondant
            $respondentInfo = $this->extractRespondentInfo($processedResponses);

            // ✅ CRÉATION DE LA RÉPONSE AVEC STOCKAGE JSON
            FormResponse::create([
                'form_id' => $this->form->id,
                'responses_data' => $processedResponses,  // ✅ Tout en JSON
                'metadata' => array_merge($this->metadata, [
                    'completion_time' => $completionTime,
                    'submitted_at' => now()->toISOString(),
                ]),
                'respondent_email' => $respondentInfo['email'],
                'respondent_name' => $respondentInfo['name'],
                'ip_address' => request()->ip(),
                'user_agent' => request()->header('User-Agent'),
                'completion_time' => $completionTime,
                'is_complete' => true,
            ]);

            // Envoyer notification si configuré
            $this->sendNotificationIfEnabled();

            // Marquer comme soumis
            $this->submitted = true;

            // Redirection si configurée
            $this->handleRedirection();

        } catch (\Exception $e) {
            $this->addError('submission', 'Une erreur est survenue lors de la soumission : '.$e->getMessage());
            Log::error('Form submission error', [
                'form_id' => $this->form->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    /**
     * Validation complète de tous les champs JSON
     */
    private function validateAllFields(): void
    {
        $this->validationErrors = [];

        foreach ($this->form->fields as $field) {
            $fieldId = $field['id'];
            $value = $this->responses[$fieldId] ?? null;

            // Validation selon le type et les règles JSON ✅
            $fieldErrors = $this->validateField($field, $value);

            if (! empty($fieldErrors)) {
                $this->validationErrors[$fieldId] = $fieldErrors;
            }
        }

        // Appliquer les erreurs à Livewire
        foreach ($this->validationErrors as $fieldId => $errors) {
            foreach ($errors as $error) {
                $this->addError("responses.{$fieldId}", $error);
            }
        }
    }

    /**
     * Validation d'un champ spécifique basée sur sa définition JSON
     */
    private function validateField(array $field, $value): array
    {
        $errors = [];
        $validation = $field['validation'] ?? [];

        // Champ requis ✅
        if (($field['is_required'] ?? false) && $this->isEmpty($value, $field['type'])) {
            $errors[] = "Le champ '{$field['label']}' est obligatoire.";

            return $errors; // Arrêter la validation si requis et vide
        }

        // Si vide et non requis, pas d'autres validations
        if ($this->isEmpty($value, $field['type'])) {
            return $errors;
        }

        // Validation selon le type ✅
        switch ($field['type']) {
            case 'email':
                if (! filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = "L'adresse email n'est pas valide.";
                }
                break;

            case 'url':
                if (! filter_var($value, FILTER_VALIDATE_URL)) {
                    $errors[] = "L'URL n'est pas valide.";
                }
                break;

            case 'number':
                if (! is_numeric($value)) {
                    $errors[] = 'La valeur doit être un nombre.';
                } else {
                    $numValue = (float) $value;
                    if (isset($validation['min']) && $numValue < $validation['min']) {
                        $errors[] = "La valeur doit être supérieure ou égale à {$validation['min']}.";
                    }
                    if (isset($validation['max']) && $numValue > $validation['max']) {
                        $errors[] = "La valeur doit être inférieure ou égale à {$validation['max']}.";
                    }
                }
                break;

            case 'text':
            case 'textarea':
                $length = strlen($value);
                if (isset($validation['min_length']) && $length < $validation['min_length']) {
                    $errors[] = "Le texte doit contenir au moins {$validation['min_length']} caractères.";
                }
                if (isset($validation['max_length']) && $length > $validation['max_length']) {
                    $errors[] = "Le texte ne peut pas dépasser {$validation['max_length']} caractères.";
                }
                if (isset($validation['pattern']) && ! preg_match($validation['pattern'], $value)) {
                    $errors[] = "Le format du texte n'est pas valide.";
                }
                break;

            case 'date':
                try {
                    $date = \Carbon\Carbon::parse($value);
                    if (isset($validation['min_date']) && $date->lt(\Carbon\Carbon::parse($validation['min_date']))) {
                        $errors[] = "La date doit être postérieure au {$validation['min_date']}.";
                    }
                    if (isset($validation['max_date']) && $date->gt(\Carbon\Carbon::parse($validation['max_date']))) {
                        $errors[] = "La date doit être antérieure au {$validation['max_date']}.";
                    }
                } catch (\Exception $e) {
                    $errors[] = "La date n'est pas valide.";
                }
                break;

            case 'checkbox':
                if (is_array($value)) {
                    $selectedCount = count(array_filter($value));
                    if (isset($validation['min_choices']) && $selectedCount < $validation['min_choices']) {
                        $errors[] = "Vous devez sélectionner au moins {$validation['min_choices']} option(s).";
                    }
                    if (isset($validation['max_choices']) && $selectedCount > $validation['max_choices']) {
                        $errors[] = "Vous ne pouvez pas sélectionner plus de {$validation['max_choices']} option(s).";
                    }
                }
                break;

            case 'fire':
                if ($value && ! $value instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                    $errors[] = "Le fichier n'est pas valide.";
                } elseif ($value) {
                    // Validation taille
                    if (isset($validation['max_size']) && $value->getSize() > ($validation['max_size'] * 1024)) {
                        $errors[] = "Le fichier ne peut pas dépasser {$validation['max_size']}Ko.";
                    }

                    // Validation type
                    if (isset($validation['allowed_types'])) {
                        $extension = strtolower($value->getClientOriginalExtension());
                        if (! in_array($extension, $validation['allowed_types'])) {
                            $types = implode(', ', $validation['allowed_types']);
                            $errors[] = "Seuls les fichiers de type {$types} sont autorisés.";
                        }
                    }
                }
                break;
        }

        return $errors;
    }

    /**
     * Vérifier si une valeur est vide selon le type de champ
     */
    private function isEmpty($value, string $type): bool
    {
        switch ($type) {
            case 'checkbox':
                return empty($value) || (is_array($value) && count(array_filter($value)) === 0);
            case 'file':
                return $value === null;
            default:
                return $value === null || $value === '';
        }
    }

    /**
     * Traitement de toutes les réponses selon leur type JSON
     */
    private function processAllResponses(): array
    {
        $processed = [];

        foreach ($this->form->fields as $field) {
            $fieldId = $field['id'];
            $value = $this->responses[$fieldId] ?? null;

            $processed[$fieldId] = $this->processFieldValue($field, $value);
        }

        return $processed;
    }

    /**
     * Traitement d'une valeur selon le type de champ JSON
     */
    private function processFieldValue(array $field, $value)
    {
        switch ($field['type']) {
            case 'checkbox':
                // Filtrer les valeurs vides et conserver les indices
                return is_array($value) ? array_values(array_filter($value)) : [];

            case 'file':
                if ($value && $value instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                    // Stocker le fichier et retourner le chemin
                    $filename = Str::uuid().'.'.$value->getClientOriginalExtension();
                    $path = $value->storeAs('form-uploads', $filename, 'public');

                    return $path;
                }

                return null;

            case 'date':
            case 'datetime':
            case 'time':
                // Normaliser les formats de date
                if ($value) {
                    try {
                        return \Carbon\Carbon::parse($value)->toISOString();
                    } catch (\Exception $e) {
                        return $value;
                    }
                }

                return null;

            case 'number':
                return is_numeric($value) ? (float) $value : null;

            default:
                return $value;
        }
    }

    // =====================
    // MÉTHODES UTILITAIRES
    // =====================

    /**
     * Calculer le temps de completion en secondes
     */
    private function calculateCompletionTime(): int
    {
        if (! $this->startTime) {
            return 0;
        }

        $start = \Carbon\Carbon::parse($this->startTime);

        return $start->diffInSeconds(now());
    }

    /**
     * Extraire les informations du répondant depuis les réponses
     */
    private function extractRespondentInfo(array $responses): array
    {
        $info = ['email' => null, 'name' => null];

        foreach ($this->form->fields as $field) {
            $fieldId = $field['id'];
            $value = $responses[$fieldId] ?? null;

            // Détecter email
            if ($field['type'] === 'email' && $value) {
                $info['email'] = $value;
            }

            // Détecter nom (heuristique basique)
            if (empty($info['name']) &&
                $field['type'] === 'text' &&
                $value &&
                (stripos($field['label'], 'nom') !== false ||
                 stripos($field['label'], 'name') !== false)) {
                $info['name'] = $value;
            }
        }

        return $info;
    }

    /**
     * Détecter la plateforme depuis User-Agent
     */
    private function detectPlatform(): ?string
    {
        $userAgent = request()->header('User-Agent', '');

        if (stripos($userAgent, 'Windows') !== false) {
            return 'Windows';
        }
        if (stripos($userAgent, 'Mac') !== false) {
            return 'MacOS';
        }
        if (stripos($userAgent, 'Linux') !== false) {
            return 'Linux';
        }
        if (stripos($userAgent, 'Android') !== false) {
            return 'Android';
        }
        if (stripos($userAgent, 'iPhone') !== false) {
            return 'iOS';
        }

        return 'Unknown';
    }

    /**
     * Vérifier si la limite de réponses est atteinte
     */
    private function isResponseLimitReached(): bool
    {
        $settings = $this->form->getSettingsWithDefaults();

        if (! $settings['limit_responses'] || ! $settings['max_responses']) {
            return false;
        }

        return $this->form->responses()->count() >= $settings['max_responses'];
    }

    /**
     * Envoyer notification si activée
     */
    private function sendNotificationIfEnabled(): void
    {
        $settings = $this->form->getSettingsWithDefaults();

        if ($settings['send_notification'] && $settings['notification_email']) {
            // TODO: Implémenter l'envoi d'email
            // \Mail::to($settings['notification_email'])->send(new FormSubmittedMail($this->form, $response));
        }
    }

    /**
     * Gérer la redirection après soumission
     */
    private function handleRedirection(): void
    {
        $settings = $this->form->getSettingsWithDefaults();

        if ($settings['redirect_url']) {
            $this->redirect($settings['redirect_url']);
        }
    }

    // =====================
    // MÉTHODES POUR LA VUE
    // =====================

    /**
     * Obtenir le message de confirmation
     */
    public function getConfirmationMessage(): string
    {
        $settings = $this->form->getSettingsWithDefaults();

        return $settings['confirmation_message'] ?? 'Merci pour votre réponse !';
    }

    /**
     * Vérifier si la barre de progression doit être affichée
     */
    public function shouldShowProgressBar(): bool
    {
        $settings = $this->form->getSettingsWithDefaults();

        return $settings['progress_bar'] ?? false;
    }

    /**
     * Calculer le pourcentage de progression
     */
    public function getProgressPercentage(): int
    {
        $totalFields = count($this->form->fields);
        if ($totalFields === 0) {
            return 100;
        }

        $completedFields = 0;
        foreach ($this->form->fields as $field) {
            $fieldId = $field['id'];
            $value = $this->responses[$fieldId] ?? null;

            if (! $this->isEmpty($value, $field['type'])) {
                $completedFields++;
            }
        }

        return (int) (($completedFields / $totalFields) * 100);
    }

    // =====================
    // RENDER
    // =====================

    public function render()
    {
        return view('livewire.form-renderer')
            ->layout('components.layouts.app', [
                'title' => $this->form->title,
                'description' => $this->form->description,
            ]);
    }
}
