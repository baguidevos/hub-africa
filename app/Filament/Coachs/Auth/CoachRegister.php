<?php

namespace App\Filament\Coachs\Auth;


use App\Enums\TypeUserEnum;
use App\Filament\Admin\Resources\Personas\Schemas\PersonaForm;
use App\Filament\Forms\Components\ImageRadioGroup;
use App\Mail\NewCoachDemandeAppartenance;
use App\Models\Sae;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Auth\Events\Registered;
use Filament\Auth\Pages\Register;
use Filament\Facades\Filament;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconSize;
use Filament\Support\Enums\Size;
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
                    Wizard\Step::make('Choix de la SAE principale')
                        ->skipRenderAfterStateUpdated()
                        ->description('Sélectionnez votre structure d\'accompagnement (SAE) principale')
                        ->components([
                            Callout::make('info')
                                ->description(fn() => (new HtmlString(" <div class='p-4 space-y-4 text-lg leading-relaxed text-gray-600 dark:text-gray-400'>
     <p>🚀 <strong>Sae principal</strong><br>
         Vous devez choisir la structure d'accompagnemant a laquelle vous appartenez.
        Si vous n'appartenez a aucune structure, choisissez <b>\"Structure système dans la liste des structures\"</b>.
        </p>
 </div>")))
                                ->info()
                                ->iconSize(IconSize::ExtraExtraLarge),

                            ImageRadioGroup::make('sae')
                                ->options(Sae::get(['nom_sae', 'nom_universite', 'logo', 'id'])->toArray())
                                ->label('Sélectionner votre SAE principale')
                                ->hintAction(
                                    Action::make('explanation')
                                        ->icon('heroicon-m-question-mark-circle')
                                        ->label('Lire avant de continuer')
                                        ->color('warning')
                                        ->size('xl')
                                        ->modalHeading('Le rôle de la SAE principale')
                                        ->modalContent(fn() => view('hint_views.sae_principal'))
                                        ->modalCancelActionLabel('Fermer')
                                        ->modalSubmitAction(false)
                                )->hintIconTooltip('Cliquez moi')
                                ->validationMessages(['required' => 'Ce champ est obligatoire'])
                                ->disabled(false)
                                ->estCoach(false)
                                ->required(),
                        ]),
                    Wizard\Step::make('Choix des SAE secondaires')
                        ->skipRenderAfterStateUpdated()
                        ->description('Sélectionnez d\'autres structures avec lesquelles vous souhaitez collaborer (Optionnel)')
                        ->components([
                             Callout::make('info')
                                ->description(fn() => (new HtmlString("
                                 <div class=\"p-4 space-y-4 text-lg leading-relaxed text-gray-600 dark:text-gray-400\">
     <p>🚀 <strong>Sae Secondaires</strong><br>
         Veuillez choisir les SAES pour lesquelles vous voulez devenir <strong>COACH</strong>. Si aucune ne vous intéresse vous pouvez continuer. Vous
         avez la possibilité de le faire depuis votre panel plus tard.
        </p>
 </div>

                                ")))
                                ->info()
                                ->iconSize(IconSize::ExtraExtraLarge),
                            CheckboxList::make('saesSecondaires')
                                ->extraInputAttributes(['class' => 'peer'])
                                ->hintAction(
                                    Action::make('explanation')
                                        ->icon('heroicon-m-question-mark-circle')
                                        ->label('Plus de détails')
                                        ->color('warning')
                                        ->size('xl')
                                        ->modalHeading('Le rôle des SAE secondaires')
                                        ->modalContent(fn() => view('hint_views.saes_secondaires'))
                                        ->modalCancelActionLabel('Fermer')
                                        ->modalSubmitAction(false)
                                )->hintIconTooltip('Cliquez moi')
                                ->skipRenderAfterStateUpdated()
                                ->options(
                                    Sae::get(['nom_sae', 'nom_universite', 'logo', 'id'])
                                        ->mapWithKeys(function ($sae) {
                                            return [
                                                $sae->id => view('hint_views.sae_checkbox_list_card', compact('sae')),
                                            ];
                                        })
                                )->columns(3)
                                ->allowHtml()
                                ->searchable()
                                ->label('Liste des SAE secondaires'),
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

        // dd($this->form->getState());
        $user = DB::transaction(function (): Model {

            $data = $this->form->getState();
            //            dd($data);

            $sae_id = $this->findSae($data);

            $user = UserCreateAction::createUser($data, null, TypeUserEnum::Coach, $sae_id);

            if (isset($data['saesSecondaires']) && !empty($data['saesSecondaires'])) {
                $user->saesSecondaires()->sync($data['saesSecondaires']);
            }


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

            // Envoi d'email aux autres saes
            if (!empty($user->saesSecondaires)) {
                $user->saesSecondaires()->sync($user->sae_id);  //J'enleve la sae principal

                $user->load('saesSecondaires');
                foreach ($user->saesSecondaires as $saeSecondaire) {
                    Mail::to($saeSecondaire->email_sae)->send(new NewCoachDemandeAppartenance($user));
                }
            }

            //            $this->form->model($user)->saveRelationships();
            return $user;
        });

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
}
