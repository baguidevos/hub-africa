<?php

namespace App\Livewire;

use App\Enums\GenreEnum;
use App\Enums\IndicatifEnum;
use App\Enums\NationaliteEnum;
use App\Enums\PaysEnum;
use App\Enums\ProfessionEnum;
use App\Enums\TypeUserEnum;
use App\Filament\Forms\Components\ImageRadioGroup;
use App\Models\Sae;
use App\Models\TypeSae;
use App\Models\TypeUser;
use App\Models\User;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Auth\Events\Registered;
use Filament\Auth\Pages\Register;
use Filament\Facades\Filament;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\IconSize;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\Rules\Password;

class RegistrationForm extends Register implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    //    use HasWizard;

    //    use HasMaxContentWidth;

    protected Width|string|null $maxContentWidth = Width::ScreenTwoExtraLarge;

    //    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $title = 'Inscription Structure d\'Accompagnement';

    protected ?string $heading = "Rejoignez notre réseau de structures d'accompagnement";

    protected ?string $subheading = "Optimisez votre suivi et multipliez votre impact auprès des entrepreneurs.";

    protected string $view = 'livewire.registration-form';

    public bool $belongsToSae = false;

    public ?array $data = [];


    public function getTitle(): string|Htmlable
    {
        return "S'inscrire";
    }

    public function getSubheading(): string|Htmlable|null
    {
        return $this->subheading;
    }

    public function getHeading(): string|Htmlable
    {
        return $this->heading;
    }

    protected static bool $shouldRegisterNavigation = false;
    public function mount(): void
    {
        $this->form->fill();
    }

    public function getSteps(): array
    {
        return [];
    }

    public function form(Schema $schema): Schema
    {

        return $schema->components(
            [
                Wizard::make([
                    Wizard\Step::make('Informations personnelles')
                        ->description('Les informations personnelles et de compte')
                        ->components([
                            Fieldset::make('Informations de connexion')
                                ->components([
                                    TextInput::make('name')
                                        ->label(__('Nom'))
                                        ->required()
                                        ->minLength(2)
                                        ->maxLength(50)
                                        ->validationMessages([
                                            'required' => 'Ce champ est obligatoire',
                                            'min' => 'Le nom doit contenir au moins 2 caractères',
                                            'max' => 'Le nom ne peut pas dépasser 50 caractères',
                                        ]),
                                    TextInput::make('first_name')
                                        ->label(__('Prénom'))
                                        ->required()
                                        ->minLength(2)
                                        ->maxLength(50)
                                        ->validationMessages([
                                            'required' => 'Ce champ est obligatoire',
                                            'min' => 'Le prénom doit contenir au moins 2 caractères',
                                            'max' => 'Le prénom ne peut pas dépasser 50 caractères',
                                        ]),
                                    TextInput::make('email')
                                        ->label(__('filament-panels::auth/pages/register.form.email.label'))
                                        ->email()
                                        ->required()
                                        ->validationMessages([
                                            'required' => 'L\'adresse email est obligatoire',
                                            'email' => 'L\'adresse email doit être une adresse valide',
                                            'unique' => 'Cette adresse email est déjà utilisée',
                                        ])
                                        ->maxLength(255)
                                        ->unique('users', 'email'),
                                    TextInput::make('password')
                                        ->label(__('filament-panels::auth/pages/register.form.password.label'))
                                        ->password()
                                        ->revealable(filament()->arePasswordsRevealable())
                                        ->required()
                                        ->validationMessages(['required' => 'Ce champ est obligatoire'])
                                        ->rule(Password::default())
                                        ->showAllValidationMessages()
                                        ->dehydrateStateUsing(fn($state) => Hash::make($state))
                                        ->same('passwordConfirmation')
                                        ->validationAttribute(__('filament-panels::auth/pages/register.form.password.validation_attribute')),
                                    TextInput::make('passwordConfirmation')
                                        ->label(__('filament-panels::auth/pages/register.form.password_confirmation.label'))
                                        ->password()
                                        ->revealable(filament()->arePasswordsRevealable())
                                        ->required()
                                        ->validationMessages([
                                            'required' => 'La confirmation du mot de passe est obligatoire',
                                            'same' => 'Les mots de passe ne correspondent pas',
                                        ])
                                        ->dehydrated(false),

                                ])->columns(2),

                            Fieldset::make('Informations supplémentaires')
                                ->components(self::getFormSchema())->columns(2),
                        ])->columns(1)->icon(Heroicon::UserCircle),
                    Wizard\Step::make('List des Sae à choisir')
                        ->description('Selectionnner votre Sea, si elle n\'existe pas activer le bouton')
                        ->components([
                            Toggle::make('belongsToSae')
                                ->label('Activez si votre Sae est dans la liste')
                                ->reactive(),

                            Text::make('Veuillez aller a la page suivante pour créer votre SAE en remplissant le formulaire')
                                ->icon(Heroicon::OutlinedInformationCircle)
                                ->iconSize(IconSize::TwoExtraLarge)
                                ->iconPosition(IconPosition::Before)
                                ->badge()
                                ->color('danger')
                                ->extraAttributes(['class' => 'text-center'])
                                ->hiddenJs(<<<'Js'
$get('belongsToSae')  === true
Js
                                ),
                            ImageRadioGroup::make('sae')
                                ->options(Sae::get(['nom_sae', 'nom_universite', 'logo', 'id'])->toArray())
                                ->label('Listes des Saes')
                                ->disabled(fn(Get $get) => !$get('belongsToSae')),

                        ]),
                    Wizard\Step::make('Informations Sae')
                        ->description('Les informations sur votre structure')
                        ->components([
                            Grid::make(3)
                                ->components(self::getSaeSchema()),
                        ])->icon(Heroicon::OutlinedBuildingOffice2)
                        ->hidden(fn(Get $get) => $get('belongsToSae')),
                ])->submitAction(new HtmlString(Blade::render(<<<'BLADE'
                                                <x-filament::button
                                                    type='submit'
                                                    color='success'
                                                    size='lg'
                                                >
                                                 <div wire:loading>
                                                    <x-filament::loading-indicator class="h-5 w-5" />
                                                 </div>
                                                    Soumettre
                                                </x-filament::button>
                BLADE
                            ))),

            ]
        )->statePath('data');
    }

    /**
     * @throws \Throwable
     */
    public function create()
    {

        // dd($this->form->getState());
        // TODO: créer une fonction séparée pour créer le compte si sae choisi
        $data = $this->form->getState();

        if (isset($data['sae'])) {

            // dd($data);

            $user = DB::transaction(function () use ($data): ?Model {

                $sae = Sae::find($data['sae']);

                if (!$sae) {
                    // Notif pour erreur
                    Notification::make('erreur_sae_inexistant')
                        ->title('Sae inexistant')
                        ->body('Le sae choisi n\'existe pas, veuillez choisir un sae dans la liste ou créer votre sae')
                        ->icon(Heroicon::ExclamationTriangle)
                        ->iconColor('danger')
                        ->iconSize(IconSize::ExtraLarge)
                        ->color('danger')
                        ->send();

                    return null;
                }

                $user = $this->createUser($data, $sae->id);

                event(new Registered($user));

                // Filament::auth()->loginUsingId($user->id);

                Notification::make('enregistrement')
                    ->title('Enrégistrement effectué')
                    ->body('Votre compte a été créer avec succès')
                    ->success()
                    ->sendToDatabase($user);

                return $user;
            });

        } else {

            if (!isset($data['logo'])) {

                // Notif pour erreur
                Notification::make('erreur_fichier_manquant')
                    ->title('Fichier manquant')
                    ->body('Votre fichier manque, rechoisir le fichier')
                    ->icon(Heroicon::ExclamationTriangle)
                    ->iconColor('danger')
                    ->iconSize(IconSize::ExtraLarge)
                    ->color('danger')
                    ->send();

                return;
            }

            $user = DB::transaction(function () use ($data): ?Model {

                $sae = $this->createSae($data);

                $sae->typeSaes()->attach($data['type_sae_id']);

                $user = $this->createUser($data, $sae->id);

                event(new Registered($user));

                // Filament::auth()->loginUsingId($user->id);


                Notification::make('enregistrement')
                    ->title('Enrégistrement effectué')
                    ->body('Votre compte a été créer avec succès')
                    ->success()
                    ->sendToDatabase($user);

                return $user;
            });

        }

        if (!$user) {
            // Stoppe le processus (par exemple en empêchant la redirection)
            return;
        }

        return $this->redirect(\filament()->getPanel('saes')?->getUrl());

    }

    private function createSae(array $data)
    {

        if (isset($data['sae'])) {
            $sae = $data['sae'];
        } else {
            $sae = Sae::create([
                'email_sae' => $data['email_sae'],
                'nom_sae' => $data['nom_sae'],
                'nom_universite' => $data['nom_universite'],
                'logo' => $data['logo'],
                'est_officiel' => true,
                'vision' => $data['vision'],
                'mission' => $data['mission'],
                'objectifs' => $data['objectifs'],
                'services' => $data['services'],
                'description' => $data['description'],

            ]);
        }

        return $sae;
    }

    private function createUser(array $data, int $sae_id)
    {


        return User::create([
            'name' => $data['name'],
            'prenom' => $data['first_name'],
            'email' => $data['email'],
            'password' => $data['password'], // Il reste les conditions d'utilisation
            'telephone' => $data['telephone'],
            'indicatif' => $data['indicatif'],
            'genre' => $data['genre'],
            'profession' => $data['profession'] === 'Autre' ? $data['autre_profession'] : $data['profession'],
            'nationalite' => $data['nationalite'],
            'adresse' => $data['adresse'],
            'pays_residence' => $data['pays_residence'],
            'conditions_utilisation' => $data['conditions_utilisation'],
            'type_user_id' => TypeUser::firstWhere('libelle', TypeUserEnum::Responsable->value)['id'],
            'sae_id' => $sae_id,

        ]);
    }

    // Components

    public static function getFormSchema(): array
    {
        return [
            TextInput::make('nom')
                ->hidden(true)
                ->validationMessages(['required' => 'Ce champ est obligatoire']),
            TextInput::make('prenom')
                ->hidden(true)
                ->validationMessages(['required' => 'Ce champ est obligatoire']),
            FusedGroup::make([
                Select::make('indicatif')
                    ->options(IndicatifEnum::class)
                    ->required()
                    ->validationMessages([
                        'required' => 'L\'indicatif de téléphone est obligatoire',
                    ])
                    ->default(IndicatifEnum::Togo)
                    ->searchable(),
                TextInput::make('telephone')
                    ->placeholder('(+228) 92407089')
                    ->columnSpan(2)
                    ->required()
                    ->validationMessages([
                        'required' => 'Le numéro de téléphone est obligatoire',
                    ]),
            ])->columns(3)->label('telephone'),

            Select::make('genre')
                ->options(GenreEnum::class)
                ->required()
                ->validationMessages(['required' => 'Ce champ est obligatoire']),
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
                ->required(fn(Get $get) => $get('profession') === 'Autre')
                ->validationMessages(['required' => 'Veuillez préciser votre profession']),
            Select::make('nationalite')
                ->options(NationaliteEnum::class)
                ->searchable()
                ->required()
                ->validationMessages([
                    'required' => 'La nationalité est obligatoire',
                ]),
            TextInput::make('adresse')
                ->required()
                ->validationMessages(['required' => 'Ce champ est obligatoire']),
            Select::make('pays_residence')
                ->options(PaysEnum::class)
                ->searchable()
                ->required()
                ->validationMessages(['required' => 'Le pays de résidence est obligatoire']),
            //                                    Toggle::make('statut_approbation')
            //                                        ->required(),
            Checkbox::make('conditions_utilisation')
                ->required()
                ->accepted()
                ->label(fn() => new HtmlString('J\'accepte les <a href="/terms" target="_blank" style="text-decoration-line: underline; color: #E44CBC">conditions d\'utilisation</a>'))
                ->validationMessages(['accepted' => 'Vous devez accepter les conditions d\'utilisation']),

        ];
    }


    public static function getSaeSchema(bool $forEntrepreneur = false): array
    {
        return [
            FusedGroup::make([
                TextInput::make('nom_sae')
                    ->label('Nom du Sae')
                    ->placeholder('Nom du SAE')
                    ->required()
                    ->columns(1),
                Select::make('type_sae_id')
                    // ->relationship('typeSaes', 'libelle')
                    ->placeholder('Selection type de SAE')
                    ->label('Choisir le type de sae')
                    ->multiple()
                    ->preload()
                    ->options(
                        TypeSae::pluck('libelle', 'id')->toArray()
                    )
                    ->required(!$forEntrepreneur)
                    ->validationMessages([
                        'required' => 'Veuillez sélectionner au moins un type de SAE',
                    ]),

            ])->columns(2)
                ->label('Nom et type Sae'),
            TextInput::make('nom_universite')
                ->default('Structure Indépendante')
                ->label('Nom de l\'université')
                ->placeholder('Université d\'appartenance')
                ->hintColor('warning')
                ->hint('Si vous êtes une structure indépendante, veuillez saisir "Structure Indépendante"')
                ->columns(1)
                ->required()
                ->validationMessages([
                    'required' => 'Le nom de l\'université est obligatoire (veuillez saisir "Aucune" si non applicable)',
                ]),
            TextInput::make('email_sae')
                ->label('Email address')
                ->placeholder('Email du SAE')
                ->email()
                ->required(!$forEntrepreneur)
                ->columns(1),
            FileUpload::make('logo')
                ->required()
                ->validationMessages([
                    'required' => 'Le logo de la structure est obligatoire',
                ])
                ->preserveFilenames()
                ->disk('public')
                ->visibility('public')
                ->directory('saes/logos')
                ->columnSpanFull(),
            Grid::make(2)
                ->columnSpanFull()
                ->components([
                    MarkdownEditor::make('vision')
                        ->required(!$forEntrepreneur)
                        ->validationMessages(['required' => 'La vision est obligatoire']),
                    MarkdownEditor::make('mission')
                        ->required(!$forEntrepreneur)
                        ->validationMessages(['required' => 'La mission est obligatoire']),
                    MarkdownEditor::make('objectifs')
                        ->required(!$forEntrepreneur)
                        ->validationMessages(['required' => 'Les objectifs sont obligatoires']),
                    MarkdownEditor::make('services')
                        ->required(!$forEntrepreneur)
                        ->validationMessages(['required' => 'Les services sont obligatoires']),
                    MarkdownEditor::make('description')
                        ->required(!$forEntrepreneur)
                        ->validationMessages(['required' => 'La description est obligatoire']),
                ]),
        ];
    }
}
