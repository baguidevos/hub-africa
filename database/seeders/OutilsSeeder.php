<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Form;
use App\Models\ProgrammeAccompagnement;
use App\Models\Sae;
use App\Models\User;

class OutilsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer la première SAE
        $sae = Sae::first();
        if (!$sae) {
            $this->command->info('Aucune SAE trouvée. Créez d\'abord une SAE.');
            return;
        }

        // Récupérer le premier utilisateur
        $user = User::first();
        if (!$user) {
            $this->command->info('Aucun utilisateur trouvé. Créez d\'abord un utilisateur.');
            return;
        }

        // Créer des formulaires (outils)
        $formulaires = [
            [
                'title' => 'Business Model Canvas',
                'description' => 'Outil interactif pour créer et valider votre modèle économique. Structurez votre proposition de valeur, vos segments clients et vos flux de revenus.',
                'image' => 'https://via.placeholder.com/400x300?text=Business+Model+Canvas',
                'corps_formulaire' => json_encode([
                    'sections' => [
                        ['title' => 'Proposition de valeur', 'fields' => ['text' => 'Décrivez votre proposition de valeur']],
                        ['title' => 'Segments clients', 'fields' => ['text' => 'Identifiez vos clients cibles']],
                        ['title' => 'Flux de revenus', 'fields' => ['text' => 'Comment générez-vous des revenus ?']]
                    ]
                ]),
                'settings' => json_encode(['allow_multiple_responses' => true]),
                'theme' => json_encode(['primary_color' => '#10B981']),
                'is_active' => true,
                'allow_multiple_responses' => true,
                'collect_email' => true,
                'require_login' => false,
            ],
            [
                'title' => 'Analyse SWOT',
                'description' => 'Identifiez vos forces, faiblesses, opportunités et menaces pour prendre des décisions stratégiques éclairées.',
                'image' => 'https://via.placeholder.com/400x300?text=Analyse+SWOT',
                'corps_formulaire' => json_encode([
                    'sections' => [
                        ['title' => 'Forces', 'fields' => ['textarea' => 'Quels sont vos avantages concurrentiels ?']],
                        ['title' => 'Faiblesses', 'fields' => ['textarea' => 'Quels sont vos points d\'amélioration ?']],
                        ['title' => 'Opportunités', 'fields' => ['textarea' => 'Quelles opportunités voyez-vous ?']],
                        ['title' => 'Menaces', 'fields' => ['textarea' => 'Quels sont les risques identifiés ?']]
                    ]
                ]),
                'settings' => json_encode(['allow_multiple_responses' => true]),
                'theme' => json_encode(['primary_color' => '#3B82F6']),
                'is_active' => true,
                'allow_multiple_responses' => true,
                'collect_email' => true,
                'require_login' => false,
            ],
            [
                'title' => 'Plan Financier',
                'description' => 'Créez vos prévisions financières avec des modèles prêts à l\'emploi. Budget, trésorerie, seuil de rentabilité.',
                'image' => 'https://via.placeholder.com/400x300?text=Plan+Financier',
                'corps_formulaire' => json_encode([
                    'sections' => [
                        ['title' => 'Chiffre d\'affaires prévu', 'fields' => ['number' => 'Montant en FCFA']],
                        ['title' => 'Charges fixes', 'fields' => ['number' => 'Loyer, salaires, etc.']],
                        ['title' => 'Charges variables', 'fields' => ['number' => 'Matériel, marketing, etc.']],
                        ['title' => 'Investissement initial', 'fields' => ['number' => 'Montant nécessaire']]
                    ]
                ]),
                'settings' => json_encode(['allow_multiple_responses' => true]),
                'theme' => json_encode(['primary_color' => '#8B5CF6']),
                'is_active' => true,
                'allow_multiple_responses' => true,
                'collect_email' => true,
                'require_login' => false,
            ],
            [
                'title' => 'Étude de Marché',
                'description' => 'Analysez votre marché cible, la concurrence et les tendances pour valider votre idée d\'entreprise.',
                'image' => 'https://via.placeholder.com/400x300?text=Étude+de+Marché',
                'corps_formulaire' => json_encode([
                    'sections' => [
                        ['title' => 'Marché cible', 'fields' => ['text' => 'Décrivez votre marché cible']],
                        ['title' => 'Concurrence', 'fields' => ['text' => 'Qui sont vos concurrents ?']],
                        ['title' => 'Taille du marché', 'fields' => ['number' => 'Taille en nombre de clients']],
                        ['title' => 'Prix moyen', 'fields' => ['number' => 'Prix moyen du marché']]
                    ]
                ]),
                'settings' => json_encode(['allow_multiple_responses' => true]),
                'theme' => json_encode(['primary_color' => '#F59E0B']),
                'is_active' => true,
                'allow_multiple_responses' => true,
                'collect_email' => true,
                'require_login' => false,
            ]
        ];

        foreach ($formulaires as $formulaire) {
            Form::create([
                'sae_id' => $sae->id,
                'user_id' => $user->id,
                'uuid' => \Illuminate\Support\Str::uuid(),
                'title' => $formulaire['title'],
                'description' => $formulaire['description'],
                'image' => $formulaire['image'],
                'corps_formulaire' => $formulaire['corps_formulaire'],
                'settings' => $formulaire['settings'],
                'theme' => $formulaire['theme'],
                'is_active' => $formulaire['is_active'],
                'allow_multiple_responses' => $formulaire['allow_multiple_responses'],
                'collect_email' => $formulaire['collect_email'],
                'require_login' => $formulaire['require_login'],
            ]);
        }

        // Créer des programmes d'accompagnement
        $programmes = [
            [
                'nom_du_programme' => 'Accompagnement Startup',
                'description_du_programme' => 'Programme complet d\'accompagnement pour les startups en phase de lancement. Formation, mentorat et suivi personnalisé.',
                'date_debut' => now()->addDays(30),
                'date_fin' => now()->addDays(120),
                'debut_inscription' => now(),
                'fin_inscription' => now()->addDays(15),
                'etat_de_fermeture' => false,
            ],
            [
                'nom_du_programme' => 'Formation Entrepreneuriat',
                'description_du_programme' => 'Formation intensive de 3 mois sur les fondamentaux de l\'entrepreneuriat. Modules théoriques et pratiques.',
                'date_debut' => now()->addDays(60),
                'date_fin' => now()->addDays(150),
                'debut_inscription' => now()->addDays(15),
                'fin_inscription' => now()->addDays(45),
                'etat_de_fermeture' => false,
            ]
        ];

        foreach ($programmes as $programme) {
            ProgrammeAccompagnement::create([
                'sae_id' => $sae->id,
                'form_id' => 1, // Utiliser le premier formulaire créé
                'nom_du_programme' => $programme['nom_du_programme'],
                'description_du_programme' => $programme['description_du_programme'],
                'date_debut' => $programme['date_debut'],
                'date_fin' => $programme['date_fin'],
                'debut_inscription' => $programme['debut_inscription'],
                'fin_inscription' => $programme['fin_inscription'],
                'etat_de_fermeture' => $programme['etat_de_fermeture'],
            ]);
        }

        $this->command->info('Outils de démonstration créés avec succès !');
        $this->command->info('- 4 formulaires créés');
        $this->command->info('- 2 programmes d\'accompagnement créés');
    }
}
