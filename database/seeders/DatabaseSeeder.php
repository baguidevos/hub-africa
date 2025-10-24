<?php

namespace Database\Seeders;

use App\Enums\TypeUserEnum;
use App\Enums\NiveauAccompagnementEnum;
use App\Models\Cour;
use App\Models\Entrepreneur;
use App\Models\ProgrammeAccompagnement;
use App\Models\Projet;
use App\Models\Sae;
use App\Models\TypeUser;
use App\Models\User;
use Illuminate\Support\Str;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{

    protected static ?string $password;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        collect(array_column(TypeUserEnum::cases(), 'value'))
            ->each(fn ($type_user) => TypeUser::firstOrCreate(['libelle' => $type_user]));

        // Création manuelle d'une SAE
        $sae = Sae::create([
            'nom_sae' => 'SAE Test',
            'nom_universite' => 'Université Test',
            'email_sae' => 'test@sae.com',
            'logo' => 'https://via.placeholder.com/150x150',
            'vision' => 'Vision de la SAE test',
            'mission' => 'Mission de la SAE test',
            'objectifs' => 'Objectifs de la SAE test',
            'services' => 'Services de la SAE test',
            'description' => 'Description de la SAE test',
        ]);

        // Création manuelle d'un utilisateur
        User::firstOrCreate([
            'email' => "davidadmin@gmail.com",
        ], [
            'type_user_id' => TypeUser::first()->id,
            'sae_id' => $sae->id,
            'name' => "HIDA",
            'prenom' => "David",
            'telephone' => "+228 92407089",
            'genre' => 'male',
            'is_active' => true,
            'statut_approbation' => true,
            'profession' => 'Développeur',
            'nationalite' => 'Togo',
            'adresse' => 'Lomé, Togo',
            'pays_residence' => 'Togo',
            'conditions_utilisation' => true,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ]);

        // Création manuelle d'un entrepreneur
        $entrepreneur = Entrepreneur::create([
            'sae_id' => $sae->id,
            'nom' => 'Entrepreneur Test',
            'prenom' => 'Test',
            'email' => 'entrepreneur@test.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'telephone' => '+228 12345678',
            'genre' => 'male',
            'nationalite' => 'Togo',
            'adresse' => 'Lomé, Togo',
            'pays_residence' => 'Togo',
            'profession' => 'Entrepreneur',
            'niveau_etude' => 'Master',
            'domaine_etude' => 'Informatique',
        ]);

        // Création manuelle d'un projet
        Projet::create([
            'entrepreneur_id' => $entrepreneur->id,
            'logo' => 'https://via.placeholder.com/150x150',
            'affiche' => 'https://via.placeholder.com/300x200',
            'problematique' => 'Problématique du projet test',
            'presentation_produit_service' => 'Présentation du produit/service test',
            'segments_clients' => 'Segments clients test',
            'proposition_valeur' => 'Proposition de valeur test',
            'domaine_projet' => 'Domaine test',
            'odd' => 'ODD test',
            'resume_projet' => 'Résumé du projet test',
            'pitch_projet' => 'Pitch du projet test',
            'niveau_accompagnement' => NiveauAccompagnementEnum::Preincubation->value,
            'etape_actuelle' => 'Étape actuelle test',
            'prochaines_etapes' => 'Prochaines étapes test',
            'a_leve_des_fonds' => false,
            'montant_levee_fonds' => 0,
            'montant_investi' => 0,
            'ce_que_vous_avez_realise' => 'Réalisations test',
            'blocages' => 'Blocages test',
        ]);

    }
}

