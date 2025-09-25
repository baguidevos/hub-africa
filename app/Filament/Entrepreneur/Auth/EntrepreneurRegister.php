<?php

namespace App\Filament\Entrepreneur\Auth;


use App\Enums\TypeUserEnum;
use App\Filament\Admin\Resources\Entrepreneurs\Schemas\EntrepreneurForm;
use App\Filament\Admin\Resources\Personas\Schemas\PersonaForm;
use App\Filament\Admin\Resources\Projets\Schemas\ProjetForm;
use App\Filament\Forms\Components\ImageRadioGroup;
use App\Models\Entrepreneur;
use App\Models\Projet;
use App\Models\Sae;
use App\Models\User;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Auth\Events\Registered;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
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

class EntrepreneurRegister extends Page implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

//    use HasWizard;

//    use HasMaxContentWidth;

    protected Width|string|null $maxContentWidth = "";
//    protected static ?string $slug = "coachs/coach-register";

    protected string $view = 'filament.entrepreneur.auth.entrepreneur-register';

    protected static ?string $title = 'Inscription Entrepreneur';
    protected static bool $shouldRegisterNavigation = false;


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
                            ...EntrepreneurForm::getPersonalIformationsFields(2, 1),
                            ...EntrepreneurForm::getAdditionalFields(),
                        ])->columns(2)->icon(Heroicon::UserCircle),

                    Wizard\Step::make('Informations sur votre projet')
                        ->description('Prière de remplir les bonnes informations concernant votre projet')
                        ->components([
                            ...ProjetForm::getProjectForm()
                        ]),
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

            ])->statePath('data');
    }


    /**
     * @throws \Throwable
     */
    public function create()
    {

        $user = DB::transaction(function (): Model {

            $data = $this->form->getState();
//            dd($data, $this->findSae($data['sae']));

            // Recherche du sae choisi
            $sae = $this->findSae($data['sae']);


            /** @var Entrepreneur $entrepreneur
             * Création de l'entrepreneur
             */
            $entrepreneur = $this->createEntrepreneur($data);


            // Association aux Sae choisi
            $sae->entrepreneurs()->attach($entrepreneur);
//            $entrepreneur->sae()->associate($sae_provenance); // L'association est fait directement

            // Création du projet
            $this->createProject($data, $entrepreneur);

//            session()->regenerate();

            Filament::auth()->login($entrepreneur);

            Notification::make()
                ->title('Saved successfully')
                ->success()
                ->body('message')
                ->sendToDatabase(Auth::guard('entrepreneur')->user())
                ->send();

            Notification::make('creation_compte')
                ->title('Inscription réussie. Attandre la validation de votre compte par votre responsable !')
                ->icon(Heroicon::CheckCircle)
                ->success()
                ->send();


//            $this->form->model($user)->saveRelationships();
            return $entrepreneur;
        });

        // ds()->model($user);
        // ds(\filament()->getPanel('entrepreneur')?->getUrl());

        //rediriger vers une page de message invitant a attendre a être approuvé
//        return $this->redirectRoute('filament.entrepreneur.pages.entrepreneur-dashboard', navigate: true);
        return $this->redirectRoute('filament.entrepreneur.pages.entrepreneur-dashboard', navigate: true);

    }

    private function findSae(int $id): ?Sae
    {

        if ($id) {

            // ds(Sae::firstWhere('id',$id), $id);
            return Sae::firstWhere('id',$id);
        } else {
            Notification::make('Notif')
                ->success()
                ->title('Veuillez selctionner votre SAE')
                ->send();

        }

        return  null;
    }

    private function createUser(array $data)
    {

        return User::create([
            'name' => $data['name'],
            'first_name' => $data['first_name'],
            'email' => $data['email'],
            'password' => $data['password'], //Il reste les conditions d'utilisation

        ]);
    }

    /**
     * Création de l'entrepreneur
     * @param array $data le tableu des données du formulaire validés
     */
    private function createEntrepreneur(array $data): \Illuminate\Foundation\Auth\User
    {
//dd($this->findSae($data['sae_provenance']));
        return Entrepreneur::create([
            'sae_id' => $this->findSae($data['sae_provenance'])->id,
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'password' => $data['password'], //Il reste les conditions d'utilisation
            'telephone' => $data['telephone'],
            'genre' => $data['genre'],
            'profession' => $data['profession'],
            'nationalite' => $data['nationalite'],
            'adresse' => $data['adresse'],
            'niveau_etude' => $data['niveau_etude'],
            'statut_professionnel' => $data['statut_professionnel'],
            'domaine_etude' => $data['domaine_etude'],
            'passions' => $data['passions'],
            'realisations_personnelles' => $data['realisations_personnelles'],
            'motivation_projet' => $data['motivation_projet'],
            'plus_grande_faiblesse' => $data['plus_grande_faiblesse'],
            'pays_residence' => $data['pays_residence'],

        ]);
    }


    /**
     * Création du projet
     * @param array $data
     * @param mixed $entrepreneur
     * @return void
     */
    private function createProject(array $data, mixed $entrepreneur): void
    {
       $entrepreneur->projet()->create([
            'nom_du_projet' => $data['nom_du_projet'],
            'logo' => $data['logo'],
            'affiche' => $data['affiche'],
//            'entrepreneur_id' => $entrepreneur->id,
            'domaine_projet' => $data['domaine_projet'],
            'odd' => $data['odd'],
            'etape_actuelle' => $data['etape_actuelle'],
            'problematique' => $data['problematique'],
            'presentation_produit_service' => $data['presentation_produit_service'],
            'segments_clients' => $data['segments_clients'],
            'proposition_valeur' => $data['proposition_valeur'],
            'resume_projet' => $data['resume_projet'],
            'pitch_projet' => $data['pitch_projet'],
            'prochaines_etapes' => $data['prochaines_etapes'],
            'ce_que_vous_avez_realise' => $data['ce_que_vous_avez_realise'],
            'blocages' => $data['blocages'],
            'a_leve_des_fonds' => $data['a_leve_des_fonds'],
            'montant_levee_fonds' => $data['montant_levee_fonds'],
            'montant_investi' => $data['montant_investi'],
        ]);

    }




//
//    public function render(): View{
//        return view('livewire.registration-form');
//    }

}
