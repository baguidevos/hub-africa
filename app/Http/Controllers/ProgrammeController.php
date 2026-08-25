<?php

namespace App\Http\Controllers;

use App\Models\DemandeAccompagnement;
use App\Models\Entrepreneur;
use App\Models\Form;
use App\Models\FormResponse;
use App\Models\ProgrammeAccompagnement;
use App\Models\Sae;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ProgrammeController extends Controller
{
    /**
     * Liste des programmes d'accompagnement.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $saeId = $request->input('sae_id');
        $status = $request->input('status', 'all'); // 'all', 'open', 'closed'

        $query = ProgrammeAccompagnement::with(['sae', 'form'])
            ->whereNull('deleted_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nom_du_programme', 'like', "%{$search}%")
                    ->orWhere('description_du_programme', 'like', "%{$search}%")
                    ->orWhereHas('sae', function ($sq) use ($search) {
                        $sq->where('nom_sae', 'like', "%{$search}%");
                    });
            });
        }

        if ($saeId) {
            $query->where('sae_id', $saeId);
        }

        $now = Carbon::now();

        if ($status === 'open') {
            $query->where('etat_de_fermeture', false)
                ->where(function ($q) use ($now) {
                    $q->whereNull('fin_inscription')
                        ->orWhere('fin_inscription', '>=', $now->toDateString());
                });
        } elseif ($status === 'closed') {
            $query->where(function ($q) use ($now) {
                $q->where('etat_de_fermeture', true)
                    ->orWhere(function ($sub) use ($now) {
                        $sub->whereNotNull('fin_inscription')
                            ->where('fin_inscription', '<', $now->toDateString());
                    });
            });
        }

        $programmes = $query->latest('debut_inscription')
            ->get()
            ->map(function ($prog) use ($now) {
                $isClosed = $prog->etat_de_fermeture ||
                    ($prog->fin_inscription && Carbon::parse($prog->fin_inscription)->endOfDay()->isPast());
                $isOpenForRegistration = ! $isClosed;

                return [
                    'id' => $prog->id,
                    'nom_du_programme' => $prog->nom_du_programme,
                    'description' => $prog->description_du_programme,
                    'debut_inscription' => $prog->debut_inscription ? Carbon::parse($prog->debut_inscription)->format('d/m/Y') : null,
                    'fin_inscription' => $prog->fin_inscription ? Carbon::parse($prog->fin_inscription)->format('d/m/Y') : null,
                    'date_debut' => $prog->date_debut ? Carbon::parse($prog->date_debut)->format('d/m/Y') : null,
                    'date_fin' => $prog->date_fin ? Carbon::parse($prog->date_fin)->format('d/m/Y') : null,
                    'etat_de_fermeture' => (bool) $prog->etat_de_fermeture,
                    'is_open' => $isOpenForRegistration,
                    'sae' => $prog->sae ? [
                        'id' => $prog->sae->id,
                        'nom_sae' => $prog->sae->nom_sae,
                        'logo' => $prog->sae->logo ? asset('storage/'.$prog->sae->logo) : null,
                        'nom_universite' => $prog->sae->nom_universite,
                    ] : null,
                    'has_form' => ! empty($prog->form_id),
                ];
            });

        $saes = Sae::select('id', 'nom_sae')->orderBy('nom_sae')->get();

        return Inertia::render('all-programmes', [
            'programmes' => $programmes,
            'saes' => $saes,
            'filters' => [
                'search' => $search,
                'sae_id' => $saeId,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Afficher les détails d'un programme d'accompagnement et son formulaire.
     */
    public function show($id)
    {
        $programme = ProgrammeAccompagnement::with(['sae', 'form'])
            ->findOrFail($id);

        $now = Carbon::now();
        $isClosed = $programme->etat_de_fermeture ||
            ($programme->fin_inscription && Carbon::parse($programme->fin_inscription)->endOfDay()->isPast());
        $isOpenForRegistration = ! $isClosed;

        // Structure du formulaire
        $form = null;
        if ($programme->form) {
            $form = [
                'id' => $programme->form->id,
                'uuid' => $programme->form->uuid,
                'title' => $programme->form->title,
                'description' => $programme->form->description,
                'corps_formulaire' => $programme->form->corps_formulaire ?? [],
                'settings' => $programme->form->getSettingsWithDefaults(),
                'is_active' => $programme->form->isActive(),
            ];
        }

        $entrepreneur = Auth::guard('entrepreneur')->user();
        if (! $entrepreneur && Auth::check()) {
            $user = Auth::user();
            if ($user instanceof Entrepreneur) {
                $entrepreneur = $user;
            } else {
                $entrepreneur = Entrepreneur::where('email', $user->email)->first();
            }
        }

        $hasAlreadyApplied = false;
        if ($entrepreneur) {
            $hasAlreadyApplied = DemandeAccompagnement::where('programme_accompagnement_id', $programme->id)
                ->where('entrepreneur_id', $entrepreneur->id)
                ->exists();
        }

        $data = [
            'id' => $programme->id,
            'nom_du_programme' => $programme->nom_du_programme,
            'description_du_programme' => $programme->description_du_programme,
            'debut_inscription' => $programme->debut_inscription ? Carbon::parse($programme->debut_inscription)->format('d/m/Y') : null,
            'fin_inscription' => $programme->fin_inscription ? Carbon::parse($programme->fin_inscription)->format('d/m/Y') : null,
            'date_debut' => $programme->date_debut ? Carbon::parse($programme->date_debut)->format('d/m/Y') : null,
            'date_fin' => $programme->date_fin ? Carbon::parse($programme->date_fin)->format('d/m/Y') : null,
            'etat_de_fermeture' => (bool) $programme->etat_de_fermeture,
            'is_open' => $isOpenForRegistration,
            'sae' => $programme->sae ? [
                'id' => $programme->sae->id,
                'nom_sae' => $programme->sae->nom_sae,
                'logo' => $programme->sae->logo ? asset('storage/'.$programme->sae->logo) : null,
                'description' => $programme->sae->description,
                'nom_universite' => $programme->sae->nom_universite,
                'email' => $programme->sae->email,
                'telephone' => $programme->sae->telephone,
            ] : null,
            'form' => $form,
            'has_already_applied' => $hasAlreadyApplied,
        ];

        return Inertia::render('programme-detail', [
            'programme' => $data,
        ]);
    }

    /**
     * Soumettre une candidature à un programme (remplir le formulaire associé).
     */
    public function submitCandidature(Request $request, $id)
    {
        $programme = ProgrammeAccompagnement::with('form', 'sae')->findOrFail($id);

        // Vérifier si les inscriptions sont ouvertes
        $now = Carbon::now();
        $isClosed = $programme->etat_de_fermeture ||
            ($programme->fin_inscription && Carbon::parse($programme->fin_inscription)->endOfDay()->isPast());

        if ($isClosed) {
            return back()->withErrors(['message' => 'Les inscriptions pour ce programme sont clôturées.']);
        }

        $form = $programme->form;
        if (! $form) {
            return back()->withErrors(['message' => 'Aucun formulaire n\'est configuré pour ce programme.']);
        }

        // Récupérer les champs configurés
        $fields = $form->fields; // Collection de tous les champs
        $inputResponses = $request->input('responses', []);
        $files = $request->allFiles()['responses'] ?? [];

        // Validation dynamique
        $validationRules = [];
        $validationMessages = [];

        foreach ($fields as $field) {
            $fieldId = $field['id'] ?? null;
            if (! $fieldId) {
                continue;
            }

            $rules = [];
            $isRequired = $field['is_required'] ?? false;
            $type = $field['type'] ?? 'text';
            $validation = $field['validation'] ?? [];

            if ($isRequired) {
                $rules[] = 'required';
                $validationMessages["responses.{$fieldId}.required"] = "Le champ '{$field['label']}' est obligatoire.";
            } else {
                $rules[] = 'nullable';
            }

            switch ($type) {
                case 'email':
                    $rules[] = 'email';
                    break;
                case 'number':
                    $rules[] = 'numeric';
                    if (isset($validation['min']) && $validation['min'] !== null && $validation['min'] !== '') {
                        $rules[] = 'min:'.$validation['min'];
                    }
                    if (isset($validation['max']) && $validation['max'] !== null && $validation['max'] !== '') {
                        $rules[] = 'max:'.$validation['max'];
                    }
                    break;
                case 'text':
                case 'textarea':
                    if (isset($validation['min_length']) && $validation['min_length'] !== null && $validation['min_length'] !== '') {
                        $rules[] = 'min:'.$validation['min_length'];
                    }
                    if (isset($validation['max_length']) && $validation['max_length'] !== null && $validation['max_length'] !== '') {
                        $rules[] = 'max:'.$validation['max_length'];
                    }
                    break;
                case 'url':
                    $rules[] = 'url';
                    break;
                case 'checkbox':
                    $rules[] = 'array';
                    if (isset($validation['min_choices']) && $validation['min_choices'] !== null && $validation['min_choices'] !== '') {
                        $rules[] = 'min:'.$validation['min_choices'];
                    }
                    if (isset($validation['max_choices']) && $validation['max_choices'] !== null && $validation['max_choices'] !== '') {
                        $rules[] = 'max:'.$validation['max_choices'];
                    }
                    break;
                case 'file':
                    if (isset($validation['max_size']) && $validation['max_size'] !== null && $validation['max_size'] !== '') {
                        $rules[] = 'max:'.$validation['max_size'];
                    }
                    break;
            }

            if (! empty($rules)) {
                $validationRules["responses.{$fieldId}"] = $rules;
            }
        }

        $request->validate($validationRules, $validationMessages);

        DB::beginTransaction();
        try {
            // Traiter les réponses et les uploads de fichiers
            $processedResponses = [];

            foreach ($fields as $field) {
                $fieldId = $field['id'] ?? null;
                if (! $fieldId) {
                    continue;
                }

                if ($field['type'] === 'file') {
                    if (isset($files[$fieldId])) {
                        $file = $files[$fieldId];
                        $filename = Str::uuid().'.'.$file->getClientOriginalExtension();
                        $path = $file->storeAs('form-uploads', $filename, 'public');
                        $processedResponses[$fieldId] = $path;
                    } else {
                        $processedResponses[$fieldId] = $inputResponses[$fieldId] ?? null;
                    }
                } else {
                    $processedResponses[$fieldId] = $inputResponses[$fieldId] ?? null;
                }
            }

            // Détection du répondant (nom / email)
            $user = Auth::user();
            $entrepreneur = Auth::guard('entrepreneur')->user();
            if (! $entrepreneur && $user) {
                $entrepreneur = $user instanceof Entrepreneur ? $user : Entrepreneur::where('email', $user->email)->first();
            }

            $respondentEmail = $entrepreneur?->email ?? $user?->email;
            $respondentName = $entrepreneur ? ($entrepreneur->prenom.' '.$entrepreneur->nom) : $user?->name;

            foreach ($fields as $field) {
                $fieldId = $field['id'] ?? null;
                $val = $processedResponses[$fieldId] ?? null;
                if ($field['type'] === 'email' && $val && ! $respondentEmail) {
                    $respondentEmail = $val;
                }
                if ($field['type'] === 'text' && $val && ! $respondentName &&
                    (stripos($field['label'], 'nom') !== false || stripos($field['label'], 'name') !== false)) {
                    $respondentName = $val;
                }
            }

            if (! $entrepreneur && $respondentEmail) {
                $entrepreneur = Entrepreneur::where('email', $respondentEmail)->first();
            }

            // Créer une demande d'accompagnement si entrepreneur ou pour lier la réponse
            $demande = null;
            if ($entrepreneur) {
                $demande = DemandeAccompagnement::create([
                    'entrepreneur_id' => $entrepreneur->id,
                    'sae_id' => $programme->sae_id,
                    'programme_accompagnement_id' => $programme->id,
                    'statut_demande' => 'en_attente',
                    'date_demande' => now(),
                    'commentaire' => 'Candidature soumise via le formulaire en ligne.',
                ]);
            }

            // Créer la réponse au formulaire
            $formResponse = FormResponse::create([
                'form_id' => $form->id,
                'entrepreneur_id' => $entrepreneur?->id,
                'demande_accompagnement_id' => $demande?->id,
                'responses_data' => $processedResponses,
                'metadata' => [
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->header('User-Agent'),
                    'submitted_at' => now()->toISOString(),
                    'programme_id' => $programme->id,
                ],
                'respondent_email' => $respondentEmail,
                'respondent_name' => $respondentName,
                'ip_address' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
                'is_complete' => true,
                'submitted_at' => now(),
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Votre candidature a bien été enregistrée. Merci !');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la soumission de la candidature : '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'programme_id' => $id,
            ]);

            return back()->withErrors(['message' => 'Une erreur est survenue lors de l\'enregistrement de votre candidature. Veuillez réessayer.']);
        }
    }
}
