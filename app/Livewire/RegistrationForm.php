<?php

namespace App\Livewire;

use App\Enums\GenreEnum;
use App\Enums\TypeUserEnum;
use App\Filament\Forms\Components\ImageRadioGroup;
use App\Models\Sae;
use App\Models\TypeSae;
use App\Models\TypeUser;
use App\Models\User;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Auth\Events\Registered;
use Filament\Facades\Filament;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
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
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\Rules\Password;

class RegistrationForm extends Page implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    //    use HasWizard;

    //    use HasMaxContentWidth;

    //    protected Width|string|null $maxContentWidth = "";
    //    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $title = 'Inscription responsable et/ou SAE';

    protected string $view = 'livewire.registration-form';

    public bool $belongsToSae = false;

    public ?array $data = [];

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
                                        ->validationMessages(['required' => 'Ce champ est obligatoire']),
                                    TextInput::make('first_name')
                                        ->label(__('Prénom'))
                                        ->required()
                                        ->validationMessages(['required' => 'Ce champ est obligatoire']),
                                    TextInput::make('email')
                                        ->label(__('filament-panels::auth/pages/register.form.email.label'))
                                        ->email()
                                        ->required()
                                        ->validationMessages(['required' => 'Ce champ est obligatoire'])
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

                                ])->columns(2),

                            Fieldset::make('Informations supplémentaires')
                                ->components(self::getFormSchema())->columns(2),
                        ])->columns(2)->icon(Heroicon::UserCircle),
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
                                ->disabled(fn (Get $get) => ! $get('belongsToSae')),

                        ]),
                    Wizard\Step::make('Informations Sae')
                        ->description('Les informations sur votre structure')
                        ->components([
                            Grid::make(3)
                                ->components(self::getSaeSchema()),
                        ])->icon(Heroicon::OutlinedBuildingOffice2)
                        ->hidden(fn (Get $get) => $get('belongsToSae')),
                ])->submitAction(new HtmlString(Blade::render(<<<'BLADE'
                                                <x-filament::button
                                                    type='submit'
                                                    color='success'
                                                    size='lg'
                                                >
                                                 <div wire:loading>
                                                    <x-filament::loading-indicator class="h-5 w-5" />
                                                 </div>
                                                    Submit
                                                </x-filament::button>
                BLADE
                ))),

            ])->statePath('data');
    }

    /**
     * @throws \Throwable
     */
    public function create()
    {
        // TODO: créer une fonction séparée pour créer le compte si sae choisi
        $data = $this->form->getState();

        if (isset($data['sae'])) {

            // dd($data);

            $user = DB::transaction(function () use ($data): ?Model {

                $sae = Sae::find($data['sae']);

                if (! $sae) {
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

                $user = $this->createUser($data, $sae);

                event(new Registered($user));

                Filament::auth()->login($user);

                Notification::make('enregistrement')
                    ->title('Enrégistrement effectué')
                    ->body('Votre compte a été créer avec succès')
                    ->success()
                    ->sendToDatabase(Auth::user());

                return $user;
            });

        } else {

            if (! isset($data['logo'])) {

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

                // dd($this->data);

                $sae = $this->createSae($data);

                $sae->typeSaes()->attach($data['type_sae_id']);

                $user = $this->createUser($data, $sae);

                //            $this->createPersona($data, $user, $sae);

                event(new Registered($user));

                Filament::auth()->login($user);

                // Notification::make()
                //     ->title('Responsa')
                //     ->body('cool')
                //     ->success()
                //     ->sendToDatabase(Auth::user());

                Notification::make('enregistrement')
                    ->title('Enrégistrement effectué')
                    ->body('Votre compte a été créer avec succès')
                    ->success()
                    ->sendToDatabase(Auth::user());

                //            $this->form->model($user)->saveRelationships();

                return $user;
            });

        }

        if (! $user) {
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
                'vision' => $data['vision'],
                'mission' => $data['mission'],
                'objectifs' => $data['objectifs'],
                'services' => $data['services'],
                'description' => $data['description'],

            ]);
        }

        return $sae;
    }

    private function createUser(array $data, Sae $sae)
    {

        //        ds(TypeUser::where('libelle', TypeUserEnum::Responsable->value)->get());

        return User::create([
            'name' => $data['name'],
            'prenom' => $data['first_name'],
            'email' => $data['email'],
            'password' => $data['password'], // Il reste les conditions d'utilisation
            'telephone' => '('.$data['indicatif'].')'.$data['telephone'],
            'genre' => $data['genre'],
            'profession' => $data['profession'],
            'nationalite' => $data['nationalite'],
            'adresse' => $data['adresse'],
            'pays_residence' => $data['pays_residence'],
            'conditions_utilisation' => $data['conditions_utilisation'],
            'type_user_id' => TypeUser::firstWhere('libelle', TypeUserEnum::Responsable->value)['id'],
            'sae_id' => intval($sae->id),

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
                    ->options([
                        '+228' => '+228 (Togo)',
                        '+229' => '+229 (Bénin)',
                    ]),
                TextInput::make('telephone')
                    ->placeholder('(+228) 92407089')
//                    ->prefix('+228')
//                    ->validationMessages(['required' => 'Ce champ est obligatoire'])
                    ->columnSpan(2),
            ])->columns(3)->label('telephone'),

            Select::make('genre')
                ->options(GenreEnum::class)
                ->required()
                ->validationMessages(['required' => 'Ce champ est obligatoire']),
            TextInput::make('profession')
                ->required()
                ->validationMessages(['required' => 'Ce champ est obligatoire']),
            TextInput::make('nationalite')
                ->required(),
            TextInput::make('adresse')
                ->required()
                ->validationMessages(['required' => 'Ce champ est obligatoire']),
            TextInput::make('pays_residence')
                ->required()
                ->validationMessages(['required' => 'Ce champ est obligatoire']),
            //                                    Toggle::make('statut_approbation')
            //                                        ->required(),
            Checkbox::make('conditions_utilisation')
                ->required()
                ->accepted()
                ->validationMessages(['accepted' => 'Vous devez accepter les conditions d\'utilisation']),

        ];
        //                TextInput::make('user_id')
        //                    ->required()
        //                    ->numeric(),
        //                TextInput::make('type_persona_id')
        //                    ->required()
        //                    ->numeric(),
        //                TextInput::make('nom')
        //                    ->required(),
        //                TextInput::make('prenom')
        //                    ->required(),
        //                TextInput::make('telephone')
        //                    ->tel(),
        //                Select::make('genre')
        //                    ->searchable()
        //                    ->options(GenreEnum::class)
        //                    ->required(),
        //                TextInput::make('profession')
        //                    ->required(),
        //                TextInput::make('nationalite')
        //                    ->required(),
        //                TextInput::make('adresse')
        //                    ->required(),
        //                TextInput::make('pays_residence')
        //                    ->required(),
        //                Toggle::make('statut_approbation')
        //                    ->required(),
        //                Toggle::make('conditions_utilisation')
        //                    ->required(),
        //            ];
    }

    //
    //    public function render(): View{
    //        return view('livewire.registration-form');
    //    }

    public static function getSaeSchema(): array
    {
        return [
            FusedGroup::make([
                TextInput::make('nom_sae')
                    ->label('Nom du Sae')
                    ->placeholder('Nom du SAE')
                    ->required()
                    ->columns(1),
                Select::make('type_sae_id')
                // ->relationship('typeSaes','libelle')
                    ->placeholder('Selection type de SAE')
                    ->label('Choisir le type de sae')
                    ->multiple()
                    ->preload()
                    ->options(
                        TypeSae::pluck('libelle', 'id')->toArray()
                    ),

            ])->columns(2)
                ->label('Nom et type Sae'),
            TextInput::make('nom_universite')
                ->default('Aucune')
                ->placeholder('Université d\'appartenance')
                ->columns(1),
            TextInput::make('email_sae')
                ->label('Email address')
                ->placeholder('Email du SAE')
                ->email()
                ->required()
                ->columns(1),
            FileUpload::make('logo')
                ->required()
                ->preserveFilenames()
                ->disk('public')
                ->visibility('public')
                ->directory('saes/logos')
                ->columnSpanFull(),
            Grid::make(2)
                ->columnSpanFull()
                ->components([
                    RichEditor::make('vision')
                        ->required(),
                    RichEditor::make('mission')
                        ->required(),
                    RichEditor::make('objectifs')
                        ->required(),
                    RichEditor::make('services')
                        ->required(),
                    RichEditor::make('description')
                        ->required(),
                ]),
        ];
    }
}
