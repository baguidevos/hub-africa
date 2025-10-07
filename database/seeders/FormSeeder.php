<?php

namespace Database\Seeders;

use App\Enums\TypeUserEnum;
use App\Models\Form;
use App\Models\FormResponse;
use App\Models\TypeUser;
use App\Models\User;
use Illuminate\Database\Seeder;

class FormSeeder extends Seeder
{
    public function run(): void
    {
      // Créer un utilisateur test
        $user = User::find(1);

        // ✅ Formulaire d'exemple avec structure JSON
        $form = Form::create([
            'title' => 'Enquête de satisfaction client',
            'description' => 'Aidez-nous à améliorer notre service en partageant votre expérience',
            'user_id' => $user->id,
            'is_active' => true,

            // ✅ Définition des champs en JSON
            'fields_definition' => [
                [
                    'id' => 'field_name',
                    'type' => 'text',
                    'label' => 'Nom complet',
                    'placeholder' => 'Votre nom et prénom',
                    'help_text' => 'Saisissez votre nom complet',
                    'is_required' => true,
                    'validation' => ['min_length' => 2, 'max_length' => 100],
                    'order' => 1
                ],
                [
                    'id' => 'field_email',
                    'type' => 'email',
                    'label' => 'Adresse e-mail',
                    'placeholder' => 'votre@email.com',
                    'is_required' => true,
                    'validation' => ['email' => true],
                    'order' => 2
                ],
                [
                    'id' => 'field_satisfaction',
                    'type' => 'radio',
                    'label' => 'Comment évaluez-vous notre service ?',
                    'is_required' => true,
                    'options' => [
                        ['value' => 'excellent', 'label' => 'Excellent'],
                        ['value' => 'tres_bien', 'label' => 'Très bien'],
                        ['value' => 'correct', 'label' => 'Correct'],
                        ['value' => 'mediocre', 'label' => 'Médiocre'],
                        ['value' => 'mauvais', 'label' => 'Mauvais']
                    ],
                    'order' => 3
                ],
                [
                    'id' => 'field_services',
                    'type' => 'checkbox',
                    'label' => 'Quels services avez-vous utilisés ?',
                    'is_required' => false,
                    'options' => [
                        ['value' => 'support', 'label' => 'Support technique'],
                        ['value' => 'formation', 'label' => 'Formation'],
                        ['value' => 'conseil', 'label' => 'Conseil'],
                        ['value' => 'maintenance', 'label' => 'Maintenance']
                    ],
                    'order' => 4
                ],
                [
                    'id' => 'field_comments',
                    'type' => 'textarea',
                    'label' => 'Commentaires supplémentaires',
                    'placeholder' => 'Vos suggestions d\'amélioration...',
                    'help_text' => 'Optionnel - partagez vos commentaires',
                    'is_required' => false,
                    'validation' => ['max_length' => 1000],
                    'rows' => 4,
                    'order' => 5
                ]
            ],

            // ✅ Configuration en JSON
            'settings' => [
                'confirmation_message' => 'Merci pour votre participation !',
                'send_notification' => true,
                'notification_email' => 'admin@test.com',
                'progress_bar' => true
            ],

            // ✅ Thème en JSON
            'theme' => [
                'primary_color' => '#6366f1',
                'background_color' => '#ffffff',
                'text_color' => '#1f2937'
            ]
        ]);

        // ✅ Réponses d'exemple avec structure JSON
        FormResponse::create([
            'form_id' => $form->id,
            'respondent_email' => 'jean@test.com',
            'respondent_name' => 'Jean Dupont',
            'ip_address' => '192.168.1.1',
            'completion_time' => 180,

            // ✅ Toutes les réponses en JSON
            'responses_data' => [
                'field_name' => 'Jean Dupont',
                'field_email' => 'jean@test.com',
                'field_satisfaction' => 'excellent',
                'field_services' => ['support', 'formation'],
                'field_comments' => 'Service excellent, équipe très professionnelle !'
            ],

            // ✅ Métadonnées en JSON
            'metadata' => [
                'browser' => 'Chrome 118.0',
                'platform' => 'Windows',
                'screen_resolution' => '1920x1080',
                'referrer' => 'https://google.com'
            ]
        ]);

        FormResponse::create([
            'form_id' => $form->id,
            'respondent_email' => 'marie@test.com',
            'respondent_name' => 'Marie Martin',
            'ip_address' => '192.168.1.2',
            'completion_time' => 145,
            'responses_data' => [
                'field_name' => 'Marie Martin',
                'field_email' => 'marie@test.com',
                'field_satisfaction' => 'tres_bien',
                'field_services' => ['conseil'],
                'field_comments' => 'Bon service, quelques améliorations possibles sur les délais.'
            ],
            'metadata' => [
                'browser' => 'Firefox 119.0',
                'platform' => 'MacOS',
                'screen_resolution' => '1440x900'
            ]
        ]);
    }
}
