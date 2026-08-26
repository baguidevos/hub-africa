<?php

namespace App\Filament\Admin\Resources\Entrepreneurs\Schemas;

use App\Enums\DomaineEtudeEnum;
use App\Enums\GenreEnum;
use App\Enums\IndicatifEnum;
use App\Enums\NationaliteEnum;
use App\Enums\PaysEnum;
use App\Enums\ProfessionEnum;
use App\Enums\StatutProfessionnelEnum;
use App\Helper\CompoenentHelper;
use App\Models\Sae;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\Rules\Password;

class EntrepreneurForm
{
    public static function getEntrepreneurFormSchema(): array
    {
        return [
            ...self::getPersonalIformationsFields(2, 2),
            ...self::getAdditionalFields(),
        ];
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(self::getEntrepreneurFormSchema());
    }

    public static function getPersonalIformationsFields(?int $column, ?int $colSpan): array
    {

        return [
            Section::make('Informations de connexion')
                ->icon(Heroicon::OutlinedUser)
                ->iconColor('info')
                ->components([
                    TextInput::make('nom')
                        ->label(__('Nom'))
                        ->required()
                        ->minLength(2)
                        ->maxLength(50)
                        ->validationMessages([
                            'required' => 'Le nom est obligatoire',
                            'min' => 'Le nom doit contenir au moins 2 caractères',
                            'max' => 'Le nom ne peut pas dépasser 50 caractères',
                        ]),
                    TextInput::make('prenom')
                        ->label(__('Prénom'))
                        ->required()
                        ->minLength(2)
                        ->maxLength(50)
                        ->validationMessages([
                            'required' => 'Le prénom est obligatoire',
                            'min' => 'Le prénom doit contenir au moins 2 caractères',
                            'max' => 'Le prénom ne peut pas dépasser 50 caractères',
                        ]),
                    TextInput::make('email')
                        ->label(__('filament-panels::auth/pages/register.form.email.label'))
                        ->email()
                        ->required()
                        ->validationMessages(['required' => 'Ce champ est obligatoire'])
                        ->unique('users', 'email'),
                    TextInput::make('password')
                        ->label(__('filament-panels::auth/pages/register.form.password.label'))
                        ->password()
                        ->revealable(filament()->arePasswordsRevealable())
                        ->required()
                        ->validationMessages(['required' => 'Ce champ est obligatoire'])
                        ->rule(Password::default())
                        ->showAllValidationMessages()
                        ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                        ->same('passwordConfirmation')
                        ->validationAttribute(__('filament-panels::auth/pages/register.form.password.validation_attribute')),
                    TextInput::make('passwordConfirmation')
                        ->label(__('filament-panels::auth/pages/register.form.password_confirmation.label'))
                        ->password()
                        ->revealable(filament()->arePasswordsRevealable())
                        ->required()
                        ->validationMessages(['required' => 'Ce champ est obligatoire'])
                        ->dehydrated(false),
                    Select::make('sae_provenance')
                        ->label('Structure d\'accompagnement (SAE)')
                        ->options(
                            fn () => Sae::query()->pluck('nom_sae', 'id')
                        )
                        ->searchable()
                        ->preload()
                        ->required()
                        ->validationMessages([
                            'required' => 'La sélection d\'une structure d\'accompagnement (SAE) est obligatoire.',
                        ])
                        ->hintAction(
                            Action::make('instructions')
                                ->icon('heroicon-m-question-mark-circle')
                                ->color('warning')
                                ->label('En savoir plus')
                                ->modalHeading('Informations sur la structure d\'accompagnement')
                                ->modalContent(fn () => new HtmlString('
                                    <div class="p-4 space-y-4 text-lg leading-relaxed text-gray-600 dark:text-gray-400">
                                        <p>🔍 <strong>Vous ne trouvez pas votre structure ?</strong><br>
                                        Si votre structure d\'accompagnement ne figure pas dans la liste ci-dessus, vous pouvez l\'ajouter vous-même en cliquant sur le bouton <span class="px-2 py-0.5 rounded bg-danger-50 text-danger-600 font-bold border border-danger-200">+ (en rouge)</span> situé juste à droite de ce champ.</p>

                                        <p>🚀 <strong>Aucune structure d\'accompagnement ?</strong><br>
                                        Si vous ne provenez d\'aucune structure et que vous souhaitez soumettre une candidature libre, veuillez rechercher et sélectionner l\'option <strong>"Candidature spontanée"</strong> dans la liste.</p>
                                    </div>
                                '))
                                ->modalCancelActionLabel('Fermer')
                                ->modalSubmitAction(false)
                        )
                        ->createOptionForm(fn () => \App\Livewire\RegistrationForm::getSaeSchema(forEntrepreneur: true))
                        ->createOptionAction(
                            fn (Action $action) => $action
                                ->modalWidth(Width::FitContent)
                                ->button()
                                ->hiddenLabel()
                                ->color('danger'),
                        )
                        ->createOptionUsing(function (array $data): int {
                            $saeData = \Illuminate\Support\Arr::except($data, ['type_sae_id']);
                            // dd($saeData);
                            $sae = Sae::create($saeData);
                            if (isset($data['type_sae_id'])) {
                                $sae->typeSaes()->attach($data['type_sae_id']);
                            }

                            return $sae->id;
                        }),

                ])->columns(2)
                ->columnSpan(2)
                ->skipRenderAfterStateUpdated(),

            Section::make('Informations personnelles supplémentaires')
                ->columns($column)
                ->columnSpanFull()
                ->icon(Heroicon::UserCircle)
                ->iconColor('primary')
                ->components([
                    Select::make('genre')
                        ->options(GenreEnum::class)
                        ->required()
                        ->validationMessages(['required' => 'Le genre est obligatoire']),
                    FusedGroup::make([
                        Select::make('indicatif')
                            ->options(IndicatifEnum::class)
                            ->searchable()
                            ->columnSpan(1)
                            ->default(IndicatifEnum::Togo),
                        TextInput::make('telephone')
                            ->placeholder('92407089')
                            ->columnSpan(2),
                    ])->columns(3)->label('Téléphone'),

                    Select::make('profession')
                        ->options(ProfessionEnum::class)
                        ->searchable()
                        ->live()
                        ->required()
                        ->validationMessages(['required' => 'La profession est obligatoire']),
                    TextInput::make('autre_profession')
                        ->label('Précisez votre profession')
                        ->hiddenJs(<<<'Js'
$get('profession') !== 'Autre'
Js
                        )
                        ->required(fn (Get $get) => $get('profession') === 'Autre')
                        ->validationMessages(['required' => 'Veuillez préciser votre profession']),
                    Select::make('nationalite')
                        ->options(NationaliteEnum::class)
                        ->searchable()
                        ->required()
                        ->validationMessages(['required' => 'La nationalité est obligatoire']),
                    TextInput::make('adresse')
                        ->required()
                        ->validationMessages(['required' => 'L\'adresse est obligatoire']),
                    Select::make('pays_residence')
                        ->options(PaysEnum::class)
                        ->searchable()
                        ->required()
                        ->validationMessages(['required' => 'Le pays de résidence est obligatoire']),
                ]),
        ];
    }

    public static function getAdditionalFields(): array
    {
        return [
            Section::make('Informations supplémentaire')
                ->icon(Heroicon::InformationCircle)
                ->iconColor('danger')
                ->columns(2)
                ->components([
                    Grid::make(3)
                        ->components([
                            Select::make('niveau_etude')
                                ->options([
                                    'Primaire' => 'Primaire',
                                    'Secondaire' => 'Secondaire',
                                    'Baccalauréat' => 'Baccalauréat',
                                    'BAC+2' => 'BAC+2',
                                    'BAC+3' => 'BAC+3',
                                    'BAC+5' => 'BAC+5',
                                    'Doctorat' => 'Doctorat',
                                    'Autre' => 'Autre',
                                ])
                                ->live()
                                ->afterStateHydrated(function (Select $component, $state) {
                                    $options = [
                                        'Primaire',
                                        'Secondaire',
                                        'Baccalauréat',
                                        'BAC+2',
                                        'BAC+3',
                                        'BAC+5',
                                        'Doctorat',
                                        'Autre',
                                    ];
                                    if ($state && ! in_array($state, $options)) {
                                        $component->state('Autre');
                                    }
                                })
                                ->required()
                                ->validationMessages(['required' => 'Le niveau d\'étude est obligatoire'])
                                ->dehydrateStateUsing(fn ($state, Get $get) => $state === 'Autre' ? $get('autre_niveau_etude') : $state),
                            TextInput::make('autre_niveau_etude')
                                ->label("Précisez votre niveau d'étude")
                                ->visible(fn (Get $get) => $get('niveau_etude') === 'Autre')
                                // ->required(fn(Get $get) => $get('niveau_etude') === 'Autre')
                                ->validationMessages(['required' => 'Veuillez préciser votre niveau d\'étude'])
                                ->dehydrated(false)
                                ->afterStateHydrated(function (TextInput $component, $record) {
                                    $options = [
                                        'Primaire',
                                        'Secondaire',
                                        'Baccalauréat',
                                        'BAC+2',
                                        'BAC+3',
                                        'BAC+5',
                                        'Doctorat',
                                        'Autre',
                                    ];
                                    if ($record && $record->niveau_etude && ! in_array($record->niveau_etude, $options)) {
                                        $component->state($record->niveau_etude);
                                    }
                                }),
                            Select::make('statut_professionnel')
                                ->options(StatutProfessionnelEnum::class)
                                ->searchable()
                                ->native(false)
                                ->required()
                                ->validationMessages(['required' => 'Le statut professionnel est obligatoire']),
                            Select::make('domaine_etude')
                                ->label('Domaine d\'étude')
                                ->options(DomaineEtudeEnum::class)
                                ->searchable()
                                ->native(false)
                                ->required()
                                ->validationMessages(['required' => 'Le domaine d\'étude est obligatoire']),
                        ])->columnSpanFull(),
                    CompoenentHelper::getRichEditorComponent('passions'),
                    CompoenentHelper::getRichEditorComponent('realisations_personnelles'),
                    CompoenentHelper::getRichEditorComponent('motivation_projet'),
                    CompoenentHelper::getRichEditorComponent('plus_grande_faiblesse'),

                ])->columnSpanFull(),
        ];
    }
}
