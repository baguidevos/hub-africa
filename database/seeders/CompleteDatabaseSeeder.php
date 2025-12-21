<?php

namespace Database\Seeders;

use App\Enums\EvenementStatusEnum;
use App\Enums\GenreEnum;
use App\Enums\NiveauAccompagnementEnum;
use App\Enums\PostStatusEnum;
use App\Enums\StatutDemandeEnum;
use App\Enums\TypeUserEnum;
use App\Models\AccompagnementActif;
use App\Models\Activite;
use App\Models\Cour;
use App\Models\DemandeAccompagnement;
use App\Models\Entrepreneur;
use App\Models\Evenement;
use App\Models\Form;
use App\Models\FormResponse;
use App\Models\LivrableProjet;
use App\Models\Notation;
use App\Models\Participant;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\ProgrammeAccompagnement;
use App\Models\Projet;
use App\Models\RessourceCour;
use App\Models\Sae;
use App\Models\Tag;
use App\Models\TypeLivrableEntrepreneur;
use App\Models\TypeSae;
use App\Models\TypeUser;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CompleteDatabaseSeeder extends Seeder
{
    protected static ?string $password;

    /**
     * Seed the application's database avec des données complètes.
     */
    public function run(): void
    {
        // 1. Créer les types d'utilisateurs
        $this->seedTypeUsers();

        // 2. Créer les types de SAE
        $this->seedTypeSaes();

        // 3. Créer les SAEs
        $saes = $this->seedSaes(5);

        // 4. Créer les utilisateurs par SAE
        $this->seedUsers($saes);

        // 5. Créer les entrepreneurs
        $entrepreneurs = $this->seedEntrepreneurs($saes, 20);

        // 6. Créer les projets
        $projets = $this->seedProjets($entrepreneurs);

        // 7. Créer les formulaires
        $forms = $this->seedForms($saes);

        // 8. Créer les programmes d'accompagnement
        $programmes = $this->seedProgrammesAccompagnement($saes, $forms);

        // 9. Créer les demandes d'accompagnement
        $this->seedDemandesAccompagnement($entrepreneurs, $programmes);

        // 10. Créer les accompagnements actifs
        $this->seedAccompagnementsActifs($entrepreneurs, $saes, $programmes);

        // 11. Créer les posts et catégories
        $this->seedPostsAndCategories($saes);

        // 12. Créer les événements et activités
        $this->seedEvenementsAndActivites($saes);

        // 13. Créer les cours et ressources
        $this->seedCoursAndRessources($saes);

        // 14. Créer les livrables
        $this->seedLivrables($projets, $saes);

        // 15. Créer les réponses de formulaires
        $this->seedFormResponses($forms, $entrepreneurs);

        // 16. Créer les notations
        $this->seedNotations();
    }

    protected function seedTypeUsers(): void
    {
        collect(array_column(TypeUserEnum::cases(), 'value'))
            ->each(fn($type_user) => TypeUser::firstOrCreate(['libelle' => $type_user]));

        $this->command->info('✅ Types d\'utilisateurs créés');
    }

    protected function seedTypeSaes(): void
    {
        $types = [
            'Incubateur',
            'Accélérateur',
            'Hub d\'innovation',
            'Centre d\'entrepreneuriat',
            'Pépinière d\'entreprises',
        ];

        foreach ($types as $type) {
            TypeSae::firstOrCreate([
                'libelle' => $type,
                'description' => "Type de SAE: {$type}",
            ]);
        }

        $this->command->info('✅ Types de SAE créés');
    }

    protected function seedSaes(int $count): \Illuminate\Support\Collection
    {
        $saes = collect();

        for ($i = 0; $i < $count; $i++) {
            $sae = Sae::create([
                'nom_sae' => fake()->company() . ' SAE',
                'nom_universite' => fake()->company() . ' University',
                'email_sae' => fake()->unique()->companyEmail(),
                'logo' => 'https://via.placeholder.com/150x150',
                'vision' => fake()->sentence(15),
                'mission' => fake()->paragraph(3),
                'objectifs' => fake()->paragraph(4),
                'services' => fake()->paragraph(5),
                'description' => fake()->text(500),
            ]);

            // Attacher des types de SAE
            if (TypeSae::count() > 0) {
                $sae->typeSaes()->attach(
                    TypeSae::inRandomOrder()->limit(rand(1, 3))->pluck('id')
                );
            }

            $saes->push($sae);
        }

        $this->command->info("✅ {$count} SAEs créées");

        return $saes;
    }

    protected function seedUsers($saes): void
    {
        $typeWebmaster = TypeUser::where('libelle', TypeUserEnum::Admin->value)->first();
        $typeResponsable = TypeUser::where('libelle', TypeUserEnum::Responsable->value)->first();
        $typeCoach = TypeUser::where('libelle', TypeUserEnum::Coach->value)->first();

        // Créer un admin global
        User::create([
            'type_user_id' => $typeWebmaster->id,
            'sae_id' => $saes->first()->id,
            'name' => 'Admin',
            'prenom' => 'Super',
            'email' => 'admin@example.com',
            'telephone' => '+228 90000000',
            'genre' => GenreEnum::Masculin->value,
            'is_active' => true,
            'statut_approbation' => true,
            'profession' => 'Administrateur',
            'nationalite' => 'Togo',
            'adresse' => 'Lomé, Togo',
            'pays_residence' => 'Togo',
            'conditions_utilisation' => true,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ]);

        // Créer des responsables et coachs pour chaque SAE
        foreach ($saes as $sae) {
            // 1 responsable par SAE
            User::create([
                'type_user_id' => $typeResponsable->id,
                'sae_id' => $sae->id,
                'name' => fake()->lastName(),
                'prenom' => fake()->firstName(),
                'email' => fake()->unique()->safeEmail(),
                'telephone' => fake()->phoneNumber(),
                'genre' => fake()->randomElement([GenreEnum::Masculin->value, GenreEnum::Feminin->value]),
                'is_active' => true,
                'statut_approbation' => true,
                'profession' => 'Responsable SAE',
                'nationalite' => fake()->country(),
                'adresse' => fake()->address(),
                'pays_residence' => fake()->country(),
                'conditions_utilisation' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => Str::random(10),
            ]);

            // 3-5 coachs par SAE
            for ($i = 0; $i < rand(3, 5); $i++) {
                User::create([
                    'type_user_id' => $typeCoach->id,
                    'sae_id' => $sae->id,
                    'name' => fake()->lastName(),
                    'prenom' => fake()->firstName(),
                    'email' => fake()->unique()->safeEmail(),
                    'telephone' => fake()->phoneNumber(),
                    'genre' => fake()->randomElement([GenreEnum::Masculin->value, GenreEnum::Feminin->value]),
                    'is_active' => true,
                    'statut_approbation' => true,
                    'profession' => 'Coach',
                    'nationalite' => fake()->country(),
                    'adresse' => fake()->address(),
                    'pays_residence' => fake()->country(),
                    'conditions_utilisation' => true,
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                    'remember_token' => Str::random(10),
                ]);
            }
        }

        $this->command->info('✅ Utilisateurs créés (Admin, Responsables, Coachs)');
    }

    protected function seedEntrepreneurs($saes, int $count): \Illuminate\Support\Collection
    {
        $entrepreneurs = collect();

        foreach ($saes as $sae) {
            $perSae = (int) ceil($count / $saes->count());

            for ($i = 0; $i < $perSae; $i++) {
                $entrepreneur = Entrepreneur::create([
                    'sae_id' => $sae->id,
                    'nom' => fake()->lastName(),
                    'prenom' => fake()->firstName(),
                    'email' => fake()->unique()->safeEmail(),
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'genre' => fake()->randomElement([GenreEnum::Masculin->value, GenreEnum::Feminin->value]),
                    'telephone' => fake()->phoneNumber(),
                    'profession' => fake()->jobTitle(),
                    'nationalite' => fake()->country(),
                    'adresse' => fake()->address(),
                    'pays_residence' => fake()->country(),
                    'statut_professionnel' => fake()->randomElement(['Étudiant', 'Salarié', 'Indépendant', 'Sans emploi']),
                    'niveau_etude' => fake()->randomElement(['Bac', 'Licence', 'Master', 'Doctorat']),
                    'domaine_etude' => fake()->randomElement(['Informatique', 'Commerce', 'Finance', 'Marketing', 'Ingénierie']),
                    'passions' => fake()->sentence(10),
                    'realisations_personnelles' => fake()->paragraph(3),
                    'motivation_projet' => fake()->paragraph(4),
                    'plus_grande_faiblesse' => fake()->sentence(8),
                    'remember_token' => Str::random(10),
                ]);

                // Attacher à la SAE via la table pivot
                $entrepreneur->saes()->attach($sae->id, ['rejoint_le' => now()->subDays(rand(1, 365))]);

                $entrepreneurs->push($entrepreneur);
            }
        }

        $this->command->info("✅ {$entrepreneurs->count()} Entrepreneurs créés");

        return $entrepreneurs;
    }

    protected function seedProjets($entrepreneurs): \Illuminate\Support\Collection
    {
        $projets = collect();

        foreach ($entrepreneurs as $entrepreneur) {
            $projet = Projet::create([
                'entrepreneur_id' => $entrepreneur->id,
                'nom_du_projet' => fake()->catchPhrase(),
                'logo' => 'https://via.placeholder.com/150x150',
                'affiche' => 'https://via.placeholder.com/300x200',
                'problematique' => fake()->paragraph(3),
                'presentation_produit_service' => fake()->paragraph(5),
                'segments_clients' => fake()->paragraph(3),
                'proposition_valeur' => fake()->paragraph(4),
                'domaine_projet' => fake()->randomElement(['Tech', 'Santé', 'Education', 'Agriculture', 'Finance', 'E-commerce']),
                'odd' => fake()->randomElement(['ODD 1', 'ODD 2', 'ODD 3', 'ODD 4', 'ODD 8', 'ODD 9']),
                'resume_projet' => fake()->paragraph(4),
                'pitch_projet' => fake()->paragraph(6),
                'niveau_accompagnement' => fake()->randomElement(array_column(NiveauAccompagnementEnum::cases(), 'value')),
                'etape_actuelle' => fake()->randomElement(['Idéation', 'Validation', 'Développement', 'Lancement', 'Croissance']),
                'prochaines_etapes' => fake()->paragraph(3),
                'a_leve_des_fonds' => fake()->boolean(30),
                'montant_levee_fonds' => fake()->numberBetween(10000, 1000000),
                'montant_investi' => fake()->numberBetween(5000, 500000),
                'ce_que_vous_avez_realise' => fake()->paragraph(4),
                'blocages' => fake()->paragraph(2),
            ]);

            // Attacher des coachs au projet
            $coachs = User::where('type_user_id', TypeUser::where('libelle', TypeUserEnum::Coach->value)->first()->id)
                ->inRandomOrder()
                ->limit(rand(1, 2))
                ->get();

            foreach ($coachs as $coach) {
                $projet->users()->attach($coach->id);
            }

            $projets->push($projet);
        }

        $this->command->info("✅ {$projets->count()} Projets créés");

        return $projets;
    }

    protected function seedForms($saes): \Illuminate\Support\Collection
    {
        $forms = collect();

        foreach ($saes as $sae) {
            for ($i = 0; $i < rand(2, 4); $i++) {
                $form = Form::create([
                    'uuid' => Str::uuid(),
                    'sae_id' => $sae->id,
                    'user_id' => User::where('sae_id', $sae->id)->inRandomOrder()->first()->id,
                    'title' => fake()->sentence(5),
                    'description' => fake()->paragraph(2),
                    'corps_formulaire' => [
                        [
                            'id' => 'field_' . uniqid(),
                            'type' => 'text',
                            'label' => 'Nom complet',
                            'required' => true,
                            'order' => 0,
                        ],
                        [
                            'id' => 'field_' . uniqid(),
                            'type' => 'email',
                            'label' => 'Email',
                            'required' => true,
                            'order' => 1,
                        ],
                        [
                            'id' => 'field_' . uniqid(),
                            'type' => 'textarea',
                            'label' => 'Motivation',
                            'required' => true,
                            'order' => 2,
                        ],
                    ],
                    'settings' => [
                        'confirmation_message' => 'Merci pour votre réponse !',
                        'collect_timestamps' => true,
                        'progress_bar' => true,
                    ],
                    'theme' => [
                        'primary_color' => '#3B82F6',
                        'font_family' => 'Inter',
                    ],
                    'is_active' => true,
                    'allow_multiple_responses' => false,
                    'collect_email' => true,
                    'require_login' => false,
                    'closes_at' => fake()->boolean(70) ? null : now()->addDays(rand(30, 90)),
                ]);

                $forms->push($form);
            }
        }

        $this->command->info("✅ {$forms->count()} Formulaires créés");

        return $forms;
    }

    protected function seedProgrammesAccompagnement($saes, $forms): \Illuminate\Support\Collection
    {
        $programmes = collect();

        foreach ($saes as $sae) {
            for ($i = 0; $i < rand(2, 5); $i++) {
                $dateDebut = now()->addDays(rand(-180, 30));
                $dateFin = (clone $dateDebut)->addMonths(rand(3, 12));

                $programme = ProgrammeAccompagnement::create([
                    'sae_id' => $sae->id,
                    'form_id' => $forms->where('sae_id', $sae->id)->random()->id ?? null,
                    'nom_du_programme' => fake()->catchPhrase() . ' Programme',
                    'description_du_programme' => fake()->paragraph(5),
                    'date_debut' => $dateDebut,
                    'date_fin' => $dateFin,
                    'debut_inscription' => (clone $dateDebut)->subDays(30),
                    'fin_inscription' => (clone $dateDebut)->subDays(7),
                    'etat_de_fermeture' => fake()->boolean(20),
                ]);

                $programmes->push($programme);
            }
        }

        $this->command->info("✅ {$programmes->count()} Programmes d'accompagnement créés");

        return $programmes;
    }

    protected function seedDemandesAccompagnement($entrepreneurs, $programmes): void
    {
        $demandesCount = 0;

        foreach ($entrepreneurs->random(min($entrepreneurs->count(), 15)) as $entrepreneur) {
            $programme = $programmes->random();

            DemandeAccompagnement::create([
                'entrepreneur_id' => $entrepreneur->id,
                'sae_id' => $programme->sae_id,
                'programme_accompagnement_id' => $programme->id,
                'statut_demande' => fake()->randomElement(array_column(StatutDemandeEnum::cases(), 'value')),
                'date_demande' => now()->subDays(rand(1, 60)),
                'commentaire' => fake()->paragraph(2),
            ]);

            $demandesCount++;
        }

        $this->command->info("✅ {$demandesCount} Demandes d'accompagnement créées");
    }

    protected function seedAccompagnementsActifs($entrepreneurs, $saes, $programmes): void
    {
        $accompagnementsCount = 0;

        foreach ($entrepreneurs->random(min($entrepreneurs->count(), 10)) as $entrepreneur) {
            $programme = $programmes->random();

            AccompagnementActif::create([
                'entrepreneur_id' => $entrepreneur->id,
                'sae_id' => $programme->sae_id,
                'programme_accompagnement_id' => $programme->id,
                'date_debut' => now()->subDays(rand(30, 180)),
                'date_fin_prevue' => now()->addDays(rand(60, 365)),
                'date_fin_reelle' => fake()->boolean(30) ? now()->subDays(rand(1, 30)) : null,
                'statut' => fake()->randomElement(['en_cours', 'termine', 'suspendu']),
            ]);

            $accompagnementsCount++;
        }

        $this->command->info("✅ {$accompagnementsCount} Accompagnements actifs créés");
    }

    protected function seedPostsAndCategories($saes): void
    {
        // Définir les catégories et tags
        $categories = ['Actualités', 'Tutoriels', 'Success Stories', 'Événements', 'Ressources'];
        $tagsNames = ['Innovation', 'Startups', 'Technologie', 'Finance', 'Marketing', 'Leadership'];

        // Créer des posts
        $postsCount = 0;

        foreach ($saes as $sae) {
            // Créer des catégories pour cette SAE
            $categoriesModels = collect();
            foreach ($categories as $cat) {
                $categoriesModels->push(PostCategory::create([
                    'sae_id' => $sae->id,
                    'name' => $cat,
                    'slug' => Str::slug($cat) . '-' . $sae->id,
                    'description' => fake()->sentence(),
                ]));
            }



            $users = User::where('sae_id', $sae->id)->get();

            // Vérifier qu'il y a au moins un utilisateur pour cette SAE
            if ($users->isEmpty()) {
                continue;
            }

            // Créer des tags (globaux, pas liés à une SAE)
            $tagsModels = collect();
            foreach ($tagsNames as $tag) {
                $tagsModels->push(Tag::create([
                    'sae_id' => $sae->id,
                    'libelle' => $tag,
                    'user_id' => $users->random()->id,
                ]));
            }

            for ($i = 0; $i < rand(5, 10); $i++) {
                $post = Post::create([
                    'sae_id' => $sae->id,
                    'user_id' => $users->random()->id,
                    'post_category_id' => $categoriesModels->random()->id,
                    'title' => fake()->sentence(6),
                    'slug' => Str::slug(fake()->sentence(6)),
                    'content' => fake()->paragraphs(5, true),
                    'thumbnail' => 'https://via.placeholder.com/800x400',
                    'status' => fake()->randomElement(array_column(PostStatusEnum::cases(), 'value')),
                ]);

                // Attacher des tags
                $post->tags()->attach(
                    $tagsModels->random(rand(1, 3))->pluck('id')
                );

                $postsCount++;
            }
        }

        $this->command->info("✅ {$postsCount} Posts créés avec catégories et tags");
    }

    protected function seedEvenementsAndActivites($saes): void
    {
        $evenementsCount = 0;
        $activitesCount = 0;

        foreach ($saes as $sae) {
            for ($i = 0; $i < rand(3, 6); $i++) {
                $dateDebut = now()->addDays(rand(-30, 60));
                $dateFin = (clone $dateDebut)->addHours(rand(2, 8));

                $evenement = Evenement::create([
                    'sae_id' => $sae->id,
                    'titre' => fake()->catchPhrase(),
                    'description' => fake()->paragraph(4),
                    'date_debut' => $dateDebut,
                    'date_fin' => $dateFin,
                    'lieu' => fake()->address(),
                    'statut' => fake()->randomElement(EvenementStatusEnum::cases()),
                    'max_participants' => rand(20, 200),
                ]);

                // Créer des activités pour l'événement
                for ($j = 0; $j < rand(2, 5); $j++) {
                    Activite::create([
                        'evenement_id' => $evenement->id,
                        'sae_id' => $sae->id,
                        'titre' => fake()->sentence(4),
                        'description' => fake()->paragraph(2),
                        'date_debut' => $dateDebut->copy()->addHours($j),
                        'date_fin' => $dateDebut->copy()->addHours($j + 1),
                        'lieu' => fake()->randomElement(['Salle A', 'Salle B', 'Auditorium', 'En ligne']),
                    ]);

                    $activitesCount++;
                }

                // Créer des participants
                $participants = Entrepreneur::inRandomOrder()->limit(rand(5, 15))->get();

                foreach ($participants as $participant) {
                    Participant::create([
                        'evenement_id' => $evenement->id,
                        'nom' => $participant->nom,
                        'prenom' => $participant->prenom,
                        'email' => $participant->email,
                    ]);
                }

                $evenementsCount++;
            }
        }

        $this->command->info("✅ {$evenementsCount} Événements et {$activitesCount} Activités créés");
    }

    protected function seedCoursAndRessources($saes): void
    {
        $coursCount = 0;
        $ressourcesCount = 0;

        foreach ($saes as $sae) {
            for ($i = 0; $i < rand(5, 10); $i++) {
                $cour = Cour::create([
                    'sae_id' => $sae->id,
                    'nom_du_cours' => fake()->sentence(5),
                    'resume_du_cours' => fake()->paragraph(3),
                    'est_public' => fake()->boolean(70),
                    'lien_video' => fake()->boolean(60) ? 'https://youtube.com/watch?v=' . Str::random(11) : null,
                    'etape_accompagnement' => fake()->randomElement(array_column(NiveauAccompagnementEnum::cases(), 'value')),
                ]);

                // Créer des ressources pour le cours
                for ($j = 0; $j < rand(2, 5); $j++) {
                    RessourceCour::create([
                        'cour_id' => $cour->id,
                        'chemin_de_la_ressource' => 'ressources/cours_' . Str::random(10) . '.pdf',
                        'lien_drive_de_la_ressource' => fake()->url(),
                        'type_de_la_ressource' => fake()->randomElement(['PDF', 'Video', 'Document', 'Lien']),
                    ]);

                    $ressourcesCount++;
                }

                $coursCount++;
            }
        }

        $this->command->info("✅ {$coursCount} Cours et {$ressourcesCount} Ressources créés");
    }

    protected function seedLivrables($projets, $saes): void
    {
        // Créer des types de livrables
        $typesLivrables = [
            'Business Plan',
            'Pitch Deck',
            'Étude de marché',
            'Prototype',
            'MVP',
            'Plan financier',
            'Rapport d\'activité',
        ];

        foreach ($saes as $sae) {
            foreach ($typesLivrables as $type) {
                TypeLivrableEntrepreneur::firstOrCreate([
                    'sae_id' => $sae->id,
                    'libelle' => $type,
                    'est_obligatoire' => fake()->boolean(20),
                ]);
            }
        }

        $livrablesCount = 0;

        foreach ($projets->random(min($projets->count(), 15)) as $projet) {
            for ($i = 0; $i < rand(1, 4); $i++) {
                LivrableProjet::create([
                    'projet_id' => $projet->id,
                    'type_livrable_entrepreneur_id' => TypeLivrableEntrepreneur::where('sae_id', $projet->entrepreneur->sae_id)->inRandomOrder()->first()->id,
                    'titre_livrable' => fake()->sentence(3),
                    'chemin_livrable' => 'documents/livrable_' . Str::random(10) . '.pdf',
                    'lien_drive' => fake()->url(),
                ]);

                $livrablesCount++;
            }
        }

        $this->command->info("✅ {$livrablesCount} Livrables créés");
    }

    protected function seedFormResponses($forms, $entrepreneurs): void
    {
        $responsesCount = 0;

        foreach ($forms->random(min($forms->count(), 10)) as $form) {
            for ($i = 0; $i < rand(3, 10); $i++) {
                $entrepreneur = $entrepreneurs->random();

                $responsesData = [];
                foreach ($form->corps_formulaire as $field) {
                    $responsesData[$field['id']] = match ($field['type']) {
                        'text' => fake()->sentence(),
                        'email' => fake()->email(),
                        'textarea' => fake()->paragraph(),
                        'number' => fake()->numberBetween(1, 100),
                        'date' => fake()->date(),
                        default => fake()->word(),
                    };
                }

                FormResponse::create([
                    'uuid' => Str::uuid(),
                    'form_id' => $form->id,
                    'entrepreneur_id' => $entrepreneur->id,
                    'responses_data' => $responsesData,
                    'metadata' => [
                        'browser' => 'Chrome',
                        'platform' => 'Windows',
                    ],
                    'respondent_email' => $entrepreneur->email,
                    'respondent_name' => $entrepreneur->nom . ' ' . $entrepreneur->prenom,
                    'ip_address' => fake()->ipv4(),
                    'user_agent' => fake()->userAgent(),
                    'completion_time' => rand(60, 600),
                    'is_complete' => true,
                    'submitted_at' => now()->subDays(rand(1, 30)),
                ]);

                $responsesCount++;
            }
        }

        $this->command->info("✅ {$responsesCount} Réponses de formulaires créées");
    }

    protected function seedNotations(): void
    {
        $demandes = DemandeAccompagnement::where('statut_demande', StatutDemandeEnum::Accepte->value)
            ->get();

        $notationsCount = 0;

        foreach ($demandes->random(min($demandes->count(), 10)) as $demande) {
            Notation::create([
                'demande_accompagnement_id' => $demande->id,
                'score' => rand(1, 5),
                'feedback' => fake()->paragraph(2),
                'observations' => fake()->paragraph(2),
                'actions_correctives' => fake()->paragraph(2),
            ]);

            $notationsCount++;
        }

        $this->command->info("✅ {$notationsCount} Notations créées");
    }
}
