<?php

namespace App\Filament\Coachs\Auth;


use App\Enums\TypeUserEnum;
use App\Filament\Admin\Resources\Personas\Schemas\PersonaForm;
use App\Filament\Forms\Components\ImageRadioGroup;
use App\Models\Sae;
use App\Models\User;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Auth\Events\Registered;
use Filament\Auth\Pages\Register;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\Rules\Password;
use App\Actions\UserCreateAction;
use App\Livewire\RegistrationForm;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewCoachRegistration;

class CoachRegister extends Register implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    //    use HasWizard;

    //    use HasMaxContentWidth;

    protected Width|string|null $maxContentWidth = Width::ScreenTwoExtraLarge;
    //    protected static ?string $slug = "coachs/coach-register";

    protected string $view = 'filament.coachs.auth.coach-register';

    protected static ?string $title = 'Inscription Coach';

    public function getTitle(): string|Htmlable
    {
        return "S'inscrire";
    }

    protected ?string $heading = "Rejoignez notre réseau de coachs experts";

    protected ?string $subheading = "Mettez votre expérience au service des entrepreneurs et boostez leur croissance.";

    public function getSubheading(): string|Htmlable|null
    {
        return $this->subheading;
    }

    public function getHeading(): string|Htmlable
    {
        return $this->heading;
    }
    protected static bool $shouldRegisterNavigation = false;
    public bool $hasFullPageLayout = true;


    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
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
                                            'required' => 'Le nom est obligatoire',
                                            'min' => 'Le nom doit contenir au moins 2 caractères',
                                            'max' => 'Le nom ne peut pas dépasser 50 caractères',
                                        ]),
                                    TextInput::make('first_name')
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


                                ])->columns(2)->skipRenderAfterStateUpdated(),

                            Fieldset::make('Informations supplémentaires')
                                ->components(RegistrationForm::getFormSchema())->columns(2),
                        ])->columns(1)->icon(Heroicon::UserCircle),
                    Wizard\Step::make('List des Sae à choisir')
                        ->skipRenderAfterStateUpdated()
                        ->description('Selectionner votre SAE')
                        ->components([

                            ImageRadioGroup::make('sae')
                                ->options(Sae::get(['nom_sae', 'nom_universite', 'logo', 'id'])->toArray())
                                ->label('Listes des Saes')
                                ->disabled(false)
                                ->required(),

                        ])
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

            ]
        )->statePath('data');
    }


    /**
     * @throws \Throwable
     */
    public function create()
    {

        $user = DB::transaction(function (): Model {

            $data = $this->form->getState();
            //            dd($data);

            $sae = $this->findSae($data);

            $user = UserCreateAction::createUser($data, $sae, TypeUserEnum::Coach);

            //            $user->persona()->create([
//                'nom' => $data['name'],
//                'prenom' => $data['first_name'],
//                'telephone' => $data['telephone'],
//                'genre' => $data['genre'],
//                'profession' => $data['profession'],
//                'nationalite' => $data['nationalite'],
//                'adresse' => $data['adresse'],
//                'pays_residence' => $data['pays_residence'],
//                'type_persona_id' => TypePersona::Responsable->value,
//                'sae_id' => $sae->id,
//
//            ]);


            event(new Registered($user));

            Filament::auth()->login($user);

            Notification::make()
                ->title('Saved successfully')
                ->success()
                ->sendToDatabase(Auth::user())
                ->send();

            Notification::make('creation_compte')
                ->title('Inscription réussie. Attendre la validation de votre compte par votre responsable !')
                ->icon(Heroicon::CheckCircle)
                ->success()
                ->send();

            session()->regenerate();

            // Envoi d'un email au SAE si présent
            if ($user->sae?->email_sae) {
                Mail::to($user->sae->email_sae)->send(new NewCoachRegistration($user));
            }

            //            $this->form->model($user)->saveRelationships();
            return $user;
        });

        // ds()->model($user);
        // ds(\filament()->getPanel('coachs')?->getUrl());

        //rediriger vers une page de message invitant a attendre a être approuvé
        return to_route('filament.coachs.pages.coach-dashboard');

    }

    private function findSae(array $data): int
    {

        if ($data['sae']) {
            $sae = $data['sae'];
        } else {
            Notification::make('Notif')
                ->success()
                ->title('Veuillez selctionner votre SAE')
                ->send();
        }

        return $sae;
    }

    private function createPersona(array $data, User $user, int $saeId = null)
    {

        $user->persona()->create([
            'nom' => $data['name'],
            'prenom' => $data['first_name'],
            'telephone' => $data['telephone'],
            'genre' => $data['genre'],
            'profession' => $data['profession'],
            'nationalite' => $data['nationalite'],
            'adresse' => $data['adresse'],
            'pays_residence' => $data['pays_residence'],
            'type_persona_id' => TypeUserEnum::Coach->value,
            'sae_id' => intval($saeId),

        ]);
    }




    //
//    public function render(): View{
//        return view('livewire.registration-form');
//    }

}
