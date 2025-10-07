<?php

namespace App\Livewire;

use App\Enums\TypeUserEnum;
use App\Filament\Admin\Resources\Personas\Schemas\PersonaForm;
use App\Filament\Forms\Components\ImageRadioGroup;
use App\Models\Sae;
use App\Models\TypeUser;
use App\Models\User;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Auth\Events\Registered;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Fieldset;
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
                                        ->dehydrateStateUsing(fn($state) => Hash::make($state))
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
                                ->components(PersonaForm::getFormSchema())->columns(2),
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
                                ->disabled(fn(Get $get) => !$get('belongsToSae')),

                        ]),
                    Wizard\Step::make('Informations Sae')
                        ->description('Les informations sur votre structure')
                        ->components([
                            Grid::make(3)
                                ->components([
                                    TextInput::make('nom_sae')
                                        ->required()
                                        ->columns(1),
                                    TextInput::make('nom_universite')
                                        ->default('Aucune')
                                        ->columns(1),
                                    TextInput::make('email_sae')
                                        ->label('Email address')
                                        ->email()
                                        ->required()
                                        ->columns(1),
                                    FileUpload::make('logo')
                                        ->required()
                                        ->preserveFilenames()
                                        ->disk('public')
                                        ->directory('saes/logos')
                                        ->columnSpanFull(),
                                    Grid::make(2)
                                        ->columnSpanFull()
                                        ->components([
                                            RichEditor::make('vision')
                                                ->required(),
                                            MarkdownEditor::make('mission')
                                                ->required(),
                                            MarkdownEditor::make('objectifs')
                                                ->required(),
                                            MarkdownEditor::make('services')
                                                ->required(),
                                            MarkdownEditor::make('description')
                                                ->required(),
                                        ])
                                ])
                        ])->icon(Heroicon::OutlinedBuildingOffice2)
                        ->hidden(fn(Get $get) => $get('belongsToSae')),
                ])->submitAction(new HtmlString(Blade::render(<<<BLADE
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
                )))

            ])->statePath('data');
    }


    /**
     * @throws \Throwable
     */
    public function create()
    {

        $user = DB::transaction(function (): Model {

            $data = $this->form->getState();
//             dd($data);

            ds(TypeUser::firstWhere('libelle', TypeUserEnum::Admin->value)->first());

            $sae = $this->createSae($data);

            $user = $this->createUser($data, $sae);

//            $this->createPersona($data, $user, $sae);

            event(new Registered($user));

            Filament::auth()->login($user);


            Notification::make()
                ->title('Saved successfully')
                ->body('cool')
                ->success()
                ->sendToDatabase(Auth::user());

            Notification::make('enregistrement')
                ->title('Enrégistrement effectué')
                ->body('Votre compte a été créer avec succès')
                ->success()
                ->send();


//            $this->form->model($user)->saveRelationships();
            return $user;
        });

        ds()->model($user);
        ds(\filament()->getPanel('saes')?->getUrl());

        return $this->redirect(\filament()->getPanel('saes')?->getUrl(), true);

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

            ])->id;
        }


        return $sae;
    }

    private function createUser(array $data, int $sae_id)
    {

//        ds(TypeUser::where('libelle', TypeUserEnum::Responsable->value)->get());

        return User::create([
            'name' => $data['name'],
            'prenom' => $data['first_name'],
            'email' => $data['email'],
            'password' => $data['password'], //Il reste les conditions d'utilisation
            'telephone' => '(' . $data['indicatif'] . ')' . $data['telephone'],
            'genre' => $data['genre'],
            'profession' => $data['profession'],
            'nationalite' => $data['nationalite'],
            'adresse' => $data['adresse'],
            'pays_residence' => $data['pays_residence'],
            'conditions_utilisation' => $data['conditions_utilisation'],
            'type_user_id' => TypeUser::firstWhere('libelle', TypeUserEnum::Responsable->value)['id'],
            'sae_id' => intval($sae_id),


        ]);
    }

//
//    public function render(): View{
//        return view('livewire.registration-form');
//    }

}
