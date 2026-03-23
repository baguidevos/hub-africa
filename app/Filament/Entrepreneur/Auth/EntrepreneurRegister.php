<?php

namespace App\Filament\Entrepreneur\Auth;

use App\Filament\Admin\Resources\Entrepreneurs\Schemas\EntrepreneurForm;
use App\Filament\Admin\Resources\Projets\Schemas\ProjetForm;
use App\Filament\Traits\AuthTrait\AccessEntrepreneurResourceTrait;
use App\Models\Entrepreneur;
use App\Models\Projet;
use App\Models\Sae;
use App\Models\User;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Auth\Pages\Register;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewEntrepreneurRegistration;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class EntrepreneurRegister extends Register implements HasActions, HasSchemas
{
    use AccessEntrepreneurResourceTrait;
    use InteractsWithActions;
    use InteractsWithSchemas;

    protected Width|string|null $maxContentWidth = Width::ScreenTwoExtraLarge;

    //    protected static ?string $slug = "coachs/coach-register";

    protected string $view = 'filament.entrepreneur.auth.entrepreneur-register';

    protected static ?string $title = 'Inscription Entrepreneur';

    public function getTitle(): string|Htmlable
    {
        return "S'inscrire";
    }

    protected ?string $heading = "Lancez votre projet dès aujourd'hui";

    protected ?string $subheading = "Rejoignez Hub-Africa et transformez votre vision en réalité.";

    public function getSubheading(): string|Htmlable|null
    {
        return $this->subheading;
    }

    public function getHeading(): string|Htmlable
    {
        return $this->heading;
    }

    protected static bool $shouldRegisterNavigation = false;

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return Auth::guard('entrepreneur')->guest();
    }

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
                            ProjetForm::getTitleAndFilesSection($this->getAfficheAndLogoFieldForRegisterForm()),
                            ProjetForm::getProjectDetailSection(),
                            ProjetForm::getFinanceSection(),
                        ]),
                ])->submitAction(new HtmlString(Blade::render(<<<'BLADE'

<x-filament::button
type='submit'
color='success'
size='lg'
>
<div wire:loading>
    <x-filament::loading-indicator class="h-5 w-5" />
</div>
Soumettre le fomulaire
</x-filament::button>

BLADE
                            ))),

            ]
        )->statePath('data');
    }

    /**
     * Crée un nouveau compte entrepreneur avec son projet
     */
    public function create()
    {
        try {
            $user = DB::transaction(function (): Model {
                $data = $this->form->getState();

                // Création de l'entrepreneur
                $entrepreneur = $this->createEntrepreneur($data);

                // Création du projet
                $this->createProject($data, $entrepreneur);

                return $entrepreneur;
            });

            Notification::make('creation_compte')
                ->title('Inscription réussie. Votre demande d\'adhésion est en attente de validation par la SAE sélectionnée !')
                ->icon(Heroicon::CheckCircle)
                ->success()
                ->send();

            // Filament::auth()->loginUsingId($user->id);

            // Envoi d'un email au SAE si présent
            if ($user->sae?->email_sae) {
                Mail::to($user->sae->email_sae)->send(new NewEntrepreneurRegistration($user));
            }

            return $this->redirectRoute('filament.entrepreneur.pages.entrepreneur-dashboard');

        } catch (\Exception $e) {
            Notification::make('erreur_inscription')
                ->title('Erreur lors de l\'inscription')
                ->body($e->getMessage())
                ->danger()
                ->send();

            // Log l'erreur pour le debug
            \Log::error('Erreur inscription entrepreneur', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return null;
        }
    }

    /**
     * Trouve un SAE par son ID
     *
     * @throws \Exception Si le SAE n'est pas trouvé
     */
    private function findSae(?int $id): ?Sae
    {
        if (!$id) {
            return null;
        }

        $sae = Sae::find($id);

        if (!$sae) {
            throw new \Exception("Le SAE sélectionné n'existe pas. Veuillez sélectionner un SAE valide.");
        }

        return $sae;
    }



    /**
     * Création de l'entrepreneur
     *
     * @param  array  $data  Données du formulaire validées
     * @return Entrepreneur
     */
    private function createEntrepreneur(array $data): \Illuminate\Foundation\Auth\User
    {
        $sae = $this->findSae($data['sae_provenance'] ?? null);

        return Entrepreneur::create([
            'sae_id' => null,
            'requested_sae_id' => $sae?->id,
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'password' => $data['password'],
            'telephone' => $data['telephone'],
            'genre' => $data['genre'],
            'profession' => $data['profession'] === 'Autre' ? ($data['autre_profession'] ?? 'Autre') : $data['profession'],
            'nationalite' => $data['nationalite'],
            'adresse' => $data['adresse'],
            'niveau_etude' => $data['niveau_etude'] === 'Autre' ? ($data['autre_niveau_etude'] ?? 'Autre') : $data['niveau_etude'],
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
     * Création du projet associé à l'entrepreneur
     */
    private function createProject(array $data, Entrepreneur $entrepreneur): void
    {
        // dd($data);
        $entrepreneur->projet()->create([
            'nom_du_projet' => $data['nom_du_projet'],
            'logo' => $data['logo'],
            'affiche' => $data['affiche'],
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



    public function getAfficheAndLogoFieldForRegisterForm()
    {
        return [
            FileUpload::make('logo')
                ->preserveFilenames()
                ->disk('public')

                ->directory(function (Get $get, $operation) {
                    $sae = Sae::find($get('sae_provenance'));
                    $sae_nom = $sae ? $sae->nom_sae : 'Independant';
                    return Str::slug($sae_nom) . '/' . 'Livrable_projet/' . Str::slug($get('nom')) . '_' . Str::slug($get('prenom'));
                })
                ->visibility('public')
                ->columns(1),
            FileUpload::make('affiche')
                ->preserveFilenames()
                ->disk('public')
                ->directory(function (Get $get) {
                    $sae = Sae::find($get('sae_provenance'));
                    $sae_nom = $sae ? $sae->nom_sae : 'Independant';
                    return Str::slug($sae_nom) . '/' . 'Livrable_projet/' . Str::slug($get('nom')) . '_' . Str::slug($get('prenom'));
                })
                ->visibility('public')
                ->columns(1),
        ];
    }


}
