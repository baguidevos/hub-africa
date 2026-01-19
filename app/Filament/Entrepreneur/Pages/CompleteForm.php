<?php

namespace App\Filament\Entrepreneur\Pages;

use App\Models\DemandeAccompagnement;
use App\Models\Entrepreneur;
use App\Models\Form as ModelsForm;
use App\Models\FormResponse;
use BackedEnum;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;

class CompleteForm extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected string $view = 'filament.entrepreneur.pages.complete-form';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $title = 'Compléter votre formulaire';

    #[Computed(persist:true, cache:true)]
    public DemandeAccompagnement $demande;
    public ModelsForm $formulaire;

    public ?array $data = [];

    #[Computed(persist:true, cache:true)]
    public function entrepreneur()
    {
        return Auth::guard('entrepreneur')->user();
    }


    public function mount(): void
    {

        // Récupérer la demande en attente de formulaire
        $pendingDemande = $this->entrepreneur->aPendingFormulaire();

        if (!$pendingDemande) {
            // Rediriger vers le dashboard si aucune demande en attente
            redirect()->route('filament.entrepreneur.pages.entrepreneur-dashboard');
            return;
        }

        $this->demande = $pendingDemande;
        $this->formulaire = $this->demande->programmeAccompagnement->form;

        // Initialiser le formulaire
        $this->form->fill([
            'formulaire_id' => $this->formulaire->id,
        ]);
    }

    public function form(Schema $form): Schema
    {
        $formulaire = $this->formulaire ?? null;
        $schema = [];

        if ($formulaire) {
            foreach ($formulaire->corps_formulaire as $section) {
                $fields = [];

                foreach ($section['data']['fields_definition'] as $field) {
                    $type = $field['type'];
                    $data = $field['data'];

                    $fieldComponent = match ($type) {
                        'text' => Forms\Components\TextInput::make($data['id'])
                            ->label($data['label'])
                            ->placeholder($data['placeholder'] ?? '')
                            ->required($data['is_required'] ?? false)
                            ->minLength($data['validation']['min_length'] ?? null)
                            ->maxLength($data['validation']['max_length'] ?? null)
                        ,

                        'textarea' => Forms\Components\Textarea::make($data['id'])
                            ->label($data['label'])
                            ->rows($data['rows'] ?? 3)
                            ->placeholder($data['placeholder'] ?? '')
                            ->required($data['is_required'] ?? false)
                            ->maxLength($data['validation']['max_length'] ?? null),

                        'email' => Forms\Components\TextInput::make($data['id'])
                            ->email()
                            ->label($data['label'])
                            ->placeholder($data['placeholder'] ?? '')
                            ->required($data['is_required'] ?? false),

                        'number' => Forms\Components\TextInput::make($data['id'])
                            ->numeric()
                            ->label($data['label'])
                            ->placeholder($data['placeholder'] ?? '')
                            ->required($data['is_required'] ?? false)
                            ->minValue($data['validation']['min'] ?? null)
                            ->maxValue($data['validation']['max'] ?? null)
                            ->step($data['validation']['step'] ?? 1),

                        'select' => Forms\Components\Select::make($data['id'])
                            ->label($data['label'])
                            ->native(false)
                            ->options(collect($data['options'] ?? [])->pluck('label', 'value'))
                            ->required($data['is_required'] ?? false),

                        'radio' => Forms\Components\Radio::make($data['id'])
                            ->label($data['label'])
                            ->options(collect($data['options'] ?? [])->pluck('label', 'value'))
                            ->required($data['is_required'] ?? false),

                        'checkbox' => Forms\Components\CheckboxList::make($data['id'])
                            ->label($data['label'])
                            ->options(collect($data['options'] ?? [])->pluck('label', 'value'))
                            ->required($data['is_required'] ?? false)
                            ->minItems($data['validation']['min_choices'] ?? null)
                            ->maxItems($data['validation']['max_choices'] ?? null),

                        'date' => Forms\Components\DatePicker::make($data['id'])
                            ->native(false)
                            ->label($data['label'])
                            ->required($data['is_required'] ?? false)
                            ->minDate($data['validation']['min_date'] ?? null)
                            ->maxDate($data['validation']['max_date'] ?? null)
                        ,

                        'time' => Forms\Components\TimePicker::make($data['id'])
                            ->native(false)
                            ->label($data['label'])
                            ->required($data['is_required'] ?? false),

                        'file' => Forms\Components\FileUpload::make($data['id'])
                            ->label($data['label'])
                            ->multiple($data['multiple'] ?? false)
                            ->maxSize($data['validation']['max_size'] ?? null)
                            // ->acceptedFileTypes(
                            //     collect($data['validation']['allowed_types'] ?? [])
                            //         ->map(fn ($type) => ".$type")
                            //         ->toArray()
                            // )
                            ->required($data['is_required'] ?? false),

                        'url' => Forms\Components\TextInput::make($data['id'])
                            ->columnSpanFull()
                            ->url()
                            ->label($data['label'])
                            ->placeholder($data['placeholder'] ?? '')
                            ->required($data['is_required'] ?? false),

                        default => null,
                    };

                    if ($fieldComponent !== null) {
                        $fields[] = $fieldComponent;
                    }
                }

                $schema[] = Section::make($section['data']['nom_section'])
                    ->collapsible()
                    ->schema($fields)
                    ->columnSpanFull();
            }
        }

        return $form
            ->schema($schema)
            ->statePath('data');
    }

    public function submit(): void
    {
        $data = $this->form->getState();

        // Créer la réponse au formulaire
        FormResponse::create([
            'uuid' => (string) Str::uuid(),
            'form_id' => $this->formulaire->id,
            'entrepreneur_id' => Auth::guard('entrepreneur')->id(),
            'demande_accompagnement_id' => $this->demande->id,
            'responses_data' => $data,
            'is_complete' => true,
            'submitted_at' => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        Notification::make()
            ->title('Formulaire soumis avec succès 🎉')
            ->success()
            ->send();

        // Rediriger vers le dashboard
        redirect()->route('filament.entrepreneur.pages.entrepreneur-dashboard');
    }

    public function getHeading(): string
    {
        return $this->formulaire->title ?? 'Formulaire requis';
    }

    public function getSubheading(): ?string
    {
        return $this->formulaire->description;
    }
}
