<?php

namespace Database\Seeders;

use App\Enums\GenreEnum;
use App\Enums\NiveauAccompagnementEnum;
use App\Enums\PostStatusEnum;
use App\Enums\TypeUserEnum;
use App\Models\Entrepreneur;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\ProgrammeAccompagnement;
use App\Models\Projet;
use App\Models\Sae;
use App\Models\Tag;
use App\Models\TypeUser;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Seeder pour créer des données de démonstration réalistes
 * Idéal pour des présentations, tests UI, ou démos clients
 */
class DemoSeeder extends Seeder
{
    protected static ?string $password;

    public function run(): void
    {
        // 1. Créer les types de base
        $this->seedTypeUsers();

        // 2. Créer IYBA (la SAE principale de démonstration)
        $iyba = $this->seedIYBA();

        // 3. Créer des utilisateurs de démonstration
        $this->seedDemoUsers($iyba);

        // 4. Créer des entrepreneurs de démonstration avec des profils variés
        $entrepreneurs = $this->seedDemoEntrepreneurs($iyba);

        // 5. Créer des projets inspirants
        $this->seedDemoProjets($entrepreneurs);

        // 6. Créer des programmes d'accompagnement
        $this->seedDemoProgrammes($iyba);

        // 7. Créer du contenu blog
        $this->seedDemoBlog($iyba);
    }

    protected function seedTypeUsers(): void
    {
        collect(array_column(TypeUserEnum::cases(), 'value'))
            ->each(fn ($type_user) => TypeUser::firstOrCreate(['libelle' => $type_user]));

        $this->command->info('✅ Types d\'utilisateurs créés');
    }

    protected function seedIYBA(): Sae
    {
        $sae = Sae::create([
            'nom_sae' => 'IYBA - Incubateur Yaoundé Business Angels',
            'nom_universite' => 'Université de Yaoundé I',
            'email_sae' => 'contact@iyba.cm',
            'logo' => 'https://via.placeholder.com/200x200/4F46E5/FFFFFF?text=IYBA',
            'vision' => 'Devenir le principal catalyseur de l\'innovation entrepreneuriale en Afrique Centrale, en créant un écosystème où chaque idée novatrice trouve les ressources et l\'accompagnement nécessaires pour se transformer en entreprise durable et à fort impact.',
            'mission' => 'Accompagner les entrepreneurs africains dans la transformation de leurs idées innovantes en entreprises viables et durables, en leur fournissant mentorat, formation, financement et accès à un réseau d\'experts et d\'investisseurs.',
            'objectifs' => "1. Former et accompagner 100+ entrepreneurs par an\n2. Faciliter la levée de fonds pour les startups prometteuses\n3. Créer un réseau solide d'investisseurs et mentors\n4. Promouvoir l'innovation technologique et sociale\n5. Contribuer au développement économique local",
            'services' => "• Programme d'incubation de 6 mois\n• Mentorat personnalisé par des entrepreneurs expérimentés\n• Formations en business development, marketing, finance\n• Accès à un espace de coworking moderne\n• Networking avec investisseurs et partenaires\n• Support juridique et comptable\n• Accès à des financements (subventions, prêts, equity)",
            'description' => 'IYBA est un incubateur d\'entreprises basé à Yaoundé, dédié au soutien des entrepreneurs innovants d\'Afrique Centrale. Nous croyons au potentiel entrepreneurial africain et travaillons à créer un écosystème favorable à l\'émergence de startups à fort impact social et économique.',
        ]);

        $this->command->info('✅ SAE IYBA créée');

        return $sae;
    }

    protected function seedDemoUsers(Sae $sae): void
    {
        $typeWebmaster = TypeUser::where('libelle', TypeUserEnum::Admin->value)->first();
        $typeResponsable = TypeUser::where('libelle', TypeUserEnum::Responsable->value)->first();
        $typeCoach = TypeUser::where('libelle', TypeUserEnum::Coach->value)->first();

        // Admin principal
        User::create([
            'type_user_id' => $typeWebmaster->id,
            'sae_id' => $sae->id,
            'name' => 'KAMGA',
            'prenom' => 'Marie-Claire',
            'email' => 'admin@iyba.cm',
            'telephone' => '+237 670 000 000',
            'genre' => GenreEnum::Feminin->value,
            'is_active' => true,
            'statut_approbation' => true,
            'profession' => 'Directrice Générale',
            'nationalite' => 'Cameroun',
            'adresse' => 'Yaoundé, Cameroun',
            'pays_residence' => 'Cameroun',
            'conditions_utilisation' => true,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ]);

        // Responsable
        User::create([
            'type_user_id' => $typeResponsable->id,
            'sae_id' => $sae->id,
            'name' => 'NKOMO',
            'prenom' => 'Jean-Baptiste',
            'email' => 'responsable@iyba.cm',
            'telephone' => '+237 670 111 111',
            'genre' => GenreEnum::Masculin->value,
            'is_active' => true,
            'statut_approbation' => true,
            'profession' => 'Responsable Programmes',
            'nationalite' => 'Cameroun',
            'adresse' => 'Yaoundé, Cameroun',
            'pays_residence' => 'Cameroun',
            'conditions_utilisation' => true,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
        ]);

        // Coachs expérimentés
        $coachs = [
            ['nom' => 'MBALLA', 'prenom' => 'Sarah', 'email' => 'sarah.mballa@iyba.cm', 'specialite' => 'Marketing Digital'],
            ['nom' => 'TCHOUPO', 'prenom' => 'David', 'email' => 'david.tchoupo@iyba.cm', 'specialite' => 'Finance & Levée de fonds'],
            ['nom' => 'EBELLE', 'prenom' => 'Grace', 'email' => 'grace.ebelle@iyba.cm', 'specialite' => 'Développement Produit'],
        ];

        foreach ($coachs as $coach) {
            User::create([
                'type_user_id' => $typeCoach->id,
                'sae_id' => $sae->id,
                'name' => $coach['nom'],
                'prenom' => $coach['prenom'],
                'email' => $coach['email'],
                'telephone' => '+237 670 '.rand(222, 999).' '.rand(111, 999),
                'genre' => fake()->randomElement([GenreEnum::Masculin->value, GenreEnum::Feminin->value]),
                'is_active' => true,
                'statut_approbation' => true,
                'profession' => 'Coach - '.$coach['specialite'],
                'nationalite' => 'Cameroun',
                'adresse' => 'Yaoundé, Cameroun',
                'pays_residence' => 'Cameroun',
                'conditions_utilisation' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => Str::random(10),
            ]);
        }

        $this->command->info('✅ Utilisateurs de démonstration créés');
    }

    protected function seedDemoEntrepreneurs(Sae $sae): \Illuminate\Support\Collection
    {
        $entrepreneurs = collect();

        $profiles = [
            [
                'nom' => 'FOUDA',
                'prenom' => 'Aïcha',
                'email' => 'aicha.fouda@example.cm',
                'genre' => GenreEnum::Feminin->value,
                'profession' => 'Ex-Consultante en Management',
                'niveau_etude' => 'Master en Gestion',
                'domaine' => 'E-commerce',
                'passion' => 'Passionnée par la mode africaine et le développement durable',
            ],
            [
                'nom' => 'NKENGUE',
                'prenom' => 'Boris',
                'email' => 'boris.nkengue@example.cm',
                'genre' => GenreEnum::Masculin->value,
                'profession' => 'Ingénieur Logiciel',
                'niveau_etude' => 'Licence en Informatique',
                'domaine' => 'FinTech',
                'passion' => 'Convaincu que la technologie peut résoudre les problèmes financiers en Afrique',
            ],
            [
                'nom' => 'AMOUGOU',
                'prenom' => 'Sandrine',
                'email' => 'sandrine.amougou@example.cm',
                'genre' => GenreEnum::Feminin->value,
                'profession' => 'Agronome',
                'niveau_etude' => 'Master en Agriculture',
                'domaine' => 'AgriTech',
                'passion' => 'Améliorer les rendements agricoles grâce aux nouvelles technologies',
            ],
            [
                'nom' => 'MVOGO',
                'prenom' => 'Patrick',
                'email' => 'patrick.mvogo@example.cm',
                'genre' => GenreEnum::Masculin->value,
                'profession' => 'Médecin',
                'niveau_etude' => 'Doctorat en Médecine',
                'domaine' => 'HealthTech',
                'passion' => 'Rendre les soins de santé accessibles à tous via le numérique',
            ],
            [
                'nom' => 'EYOUM',
                'prenom' => 'Clarisse',
                'email' => 'clarisse.eyoum@example.cm',
                'genre' => GenreEnum::Feminin->value,
                'profession' => 'Professeure',
                'niveau_etude' => 'DEA en Pédagogie',
                'domaine' => 'EdTech',
                'passion' => 'Transformer l\'éducation en Afrique grâce au digital',
            ],
        ];

        foreach ($profiles as $profile) {
            $entrepreneur = Entrepreneur::create([
                'sae_id' => $sae->id,
                'nom' => $profile['nom'],
                'prenom' => $profile['prenom'],
                'email' => $profile['email'],
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'genre' => $profile['genre'],
                'telephone' => '+237 '.rand(650, 699).' '.rand(100, 999).' '.rand(100, 999),
                'profession' => $profile['profession'],
                'nationalite' => 'Cameroun',
                'adresse' => fake()->randomElement(['Yaoundé', 'Douala', 'Bafoussam']).', Cameroun',
                'pays_residence' => 'Cameroun',
                'statut_professionnel' => fake()->randomElement(['Salarié', 'Indépendant']),
                'niveau_etude' => $profile['niveau_etude'],
                'domaine_etude' => $profile['domaine'],
                'passions' => $profile['passion'],
                'realisations_personnelles' => 'Plusieurs années d\'expérience professionnelle avec des réalisations notables dans mon domaine',
                'motivation_projet' => 'Je veux créer un impact durable et contribuer au développement économique de mon pays',
                'plus_grande_faiblesse' => 'Perfectionniste, ce qui peut parfois ralentir ma prise de décision',
                'remember_token' => Str::random(10),
            ]);

            $entrepreneur->saes()->attach($sae->id, ['rejoint_le' => now()->subDays(rand(30, 180))]);

            $entrepreneurs->push($entrepreneur);
        }

        $this->command->info('✅ '.$entrepreneurs->count().' Entrepreneurs de démonstration créés');

        return $entrepreneurs;
    }

    protected function seedDemoProjets($entrepreneurs): void
    {
        $projetsData = [
            [
                'nom' => 'AfroStyle Market',
                'domaine' => 'E-commerce',
                'problematique' => 'Difficulté pour les créateurs africains de mode de vendre leurs produits et d\'atteindre une clientèle internationale',
                'solution' => 'Plateforme e-commerce dédiée à la mode africaine, connectant créateurs et acheteurs du monde entier',
                'niveau' => NiveauAccompagnementEnum::Incubation->value,
                'fonds' => true,
                'montant' => 50000,
            ],
            [
                'nom' => 'MobiPay',
                'domaine' => 'FinTech',
                'problematique' => 'Les PME africaines ont du mal à accepter les paiements numériques de manière sécurisée et abordable',
                'solution' => 'Solution de paiement mobile simple, sécurisée et abordable pour les petites entreprises',
                'niveau' => NiveauAccompagnementEnum::Acceleration->value,
                'fonds' => true,
                'montant' => 150000,
            ],
            [
                'nom' => 'FarmConnect',
                'domaine' => 'AgriTech',
                'problematique' => 'Les petits agriculteurs manquent d\'informations et d\'outils pour optimiser leurs productions',
                'solution' => 'Application mobile fournissant conseils agronomiques, prévisions météo et connexion aux marchés',
                'niveau' => NiveauAccompagnementEnum::Incubation->value,
                'fonds' => false,
                'montant' => 25000,
            ],
            [
                'nom' => 'TeleMed Afrique',
                'domaine' => 'HealthTech',
                'problematique' => 'Accès limité aux consultations médicales dans les zones rurales',
                'solution' => 'Plateforme de télémédecine connectant patients et professionnels de santé via smartphones',
                'niveau' => NiveauAccompagnementEnum::Preincubation->value,
                'fonds' => false,
                'montant' => 10000,
            ],
            [
                'nom' => 'EduPlus',
                'domaine' => 'EdTech',
                'problematique' => 'Inégalité d\'accès à l\'éducation de qualité, surtout dans les zones reculées',
                'solution' => 'Plateforme d\'apprentissage en ligne avec contenus adaptés au curriculum africain',
                'niveau' => NiveauAccompagnementEnum::Incubation->value,
                'fonds' => true,
                'montant' => 75000,
            ],
        ];

        foreach ($entrepreneurs as $index => $entrepreneur) {
            if (! isset($projetsData[$index])) {
                break;
            }

            $data = $projetsData[$index];

            $projet = Projet::create([
                'entrepreneur_id' => $entrepreneur->id,
                'nom_du_projet' => $data['nom'],
                'logo' => 'https://via.placeholder.com/200x200/4F46E5/FFFFFF?text='.urlencode(substr($data['nom'], 0, 2)),
                'affiche' => 'https://via.placeholder.com/800x400/4F46E5/FFFFFF?text='.urlencode($data['nom']),
                'problematique' => $data['problematique'],
                'presentation_produit_service' => $data['solution'],
                'segments_clients' => 'Notre cible principale inclut: les jeunes entrepreneurs, les PME, et les particuliers en Afrique francophone',
                'proposition_valeur' => 'Nous nous différencions par notre connaissance approfondie du marché local et notre approche centrée sur l\'utilisateur africain',
                'domaine_projet' => $data['domaine'],
                'odd' => fake()->randomElement(['ODD 1 - Pas de pauvreté', 'ODD 8 - Travail décent', 'ODD 9 - Innovation', 'ODD 10 - Réduction des inégalités']),
                'resume_projet' => 'Projet innovant visant à résoudre un problème majeur en Afrique à travers la technologie',
                'pitch_projet' => 'Imaginez un monde où chaque Africain a accès à '.strtolower($data['domaine']).' de qualité. C\'est exactement ce que nous construisons avec '.$data['nom'].'.',
                'niveau_accompagnement' => $data['niveau'],
                'etape_actuelle' => match ($data['niveau']) {
                    NiveauAccompagnementEnum::Preincubation->value => 'Validation du concept',
                    NiveauAccompagnementEnum::Incubation->value => 'Développement du MVP',
                    NiveauAccompagnementEnum::Acceleration->value => 'Croissance et expansion',
                    default => 'Idéation'
                },
                'prochaines_etapes' => 'Finaliser le développement, lancer une version bêta, acquérir nos premiers utilisateurs, et préparer une levée de fonds',
                'a_leve_des_fonds' => $data['fonds'],
                'montant_levee_fonds' => $data['montant'],
                'montant_investi' => $data['fonds'] ? $data['montant'] * 0.6 : 0,
                'ce_que_vous_avez_realise' => 'Validation du marché, assemblage d\'une équipe talentueuse, développement d\'un prototype fonctionnel',
                'blocages' => 'Besoin de financement pour accélérer le développement et d\'expertise en marketing digital',
            ]);

            // Attacher des coachs
            $coachs = User::where('type_user_id', TypeUser::where('libelle', TypeUserEnum::Coach->value)->first()->id)
                ->inRandomOrder()
                ->limit(rand(1, 2))
                ->get();

            foreach ($coachs as $coach) {
                $projet->users()->attach($coach->id);
            }
        }

        $this->command->info('✅ Projets de démonstration créés');
    }

    protected function seedDemoProgrammes(Sae $sae): void
    {
        $programmes = [
            [
                'nom' => 'Starter Program 2024',
                'description' => 'Programme intensif de 3 mois pour les entrepreneurs en phase d\'idéation et de validation de concept',
                'duree_mois' => 3,
                'ferme' => false,
            ],
            [
                'nom' => 'Scale-Up Acceleration',
                'description' => 'Programme de 6 mois destiné aux startups en phase de croissance cherchant à scaler leur business model',
                'duree_mois' => 6,
                'ferme' => false,
            ],
            [
                'nom' => 'Tech4Good Initiative',
                'description' => 'Programme spécial pour les startups à impact social utilisant la technologie comme levier',
                'duree_mois' => 4,
                'ferme' => true,
            ],
        ];

        foreach ($programmes as $prog) {
            $dateDebut = now()->addDays(rand(10, 60));
            $dateFin = (clone $dateDebut)->addMonths($prog['duree_mois']);

            ProgrammeAccompagnement::create([
                'sae_id' => $sae->id,
                'form_id' => null,
                'nom_du_programme' => $prog['nom'],
                'description_du_programme' => $prog['description'],
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'debut_inscription' => now(),
                'fin_inscription' => (clone $dateDebut)->subDays(14),
                'etat_de_fermeture' => $prog['ferme'],
            ]);
        }

        $this->command->info('✅ Programmes de démonstration créés');
    }

    protected function seedDemoBlog(Sae $sae): void
    {
        // Créer des catégories
        $categories = [
            'Success Stories',
            'Conseils Entrepreneuriat',
            'Événements',
            'Actualités IYBA',
        ];

        $categoriesModels = collect();
        foreach ($categories as $cat) {
            $categoriesModels->push(PostCategory::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
                'description' => 'Articles sur '.strtolower($cat),
            ]));
        }

        // Créer des tags
        $tagsNames = ['Innovation', 'Startups', 'FinTech', 'AgriTech', 'HealthTech', 'EdTech', 'Inspiration'];
        $tagsModels = collect();
        foreach ($tagsNames as $tag) {
            $tagsModels->push(Tag::create([
                'name' => $tag,
                'slug' => Str::slug($tag),
            ]));
        }

        // Créer des posts
        $posts = [
            [
                'titre' => '5 Success Stories d\'entrepreneurs IYBA qui ont changé la donne',
                'categorie' => 'Success Stories',
                'tags' => ['Startups', 'Inspiration'],
                'contenu' => 'Découvrez les parcours inspirants de 5 entrepreneurs qui ont réussi à transformer leurs idées en entreprises florissantes grâce à l\'accompagnement IYBA...',
            ],
            [
                'titre' => 'Comment lever des fonds pour votre startup en Afrique',
                'categorie' => 'Conseils Entrepreneuriat',
                'tags' => ['Startups', 'Innovation'],
                'contenu' => 'Guide complet pour comprendre l\'écosystème du financement entrepreneurial en Afrique et maximiser vos chances de succès...',
            ],
            [
                'titre' => 'Retour sur le Pitch Day 2024',
                'categorie' => 'Événements',
                'tags' => ['Startups'],
                'contenu' => '20 startups ont présenté leurs projets devant un panel d\'investisseurs lors de notre Pitch Day annuel. Retour sur les moments forts...',
            ],
        ];

        $users = User::where('sae_id', $sae->id)->get();

        foreach ($posts as $postData) {
            $cat = $categoriesModels->firstWhere('name', $postData['categorie']);

            $post = Post::create([
                'sae_id' => $sae->id,
                'user_id' => $users->random()->id,
                'post_category_id' => $cat->id,
                'title' => $postData['titre'],
                'slug' => Str::slug($postData['titre']),
                'content' => $postData['contenu'],
                'thumbnail' => 'https://via.placeholder.com/800x400/4F46E5/FFFFFF?text=Blog',
                'status' => PostStatusEnum::PUBLISHED,
            ]);

            // Attacher les tags
            $tags = $tagsModels->whereIn('name', $postData['tags']);
            $post->tags()->attach($tags->pluck('id'));
        }

        $this->command->info('✅ Blog de démonstration créé');
    }
}
