<?php

namespace Database\Factories;

use App\Models\BusinessPlan;
use App\Models\Projet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class BusinessPlanFactory extends Factory
{
    protected $model = BusinessPlan::class;

    public function definition(): array
    {
        return [
            'projet_id' => Projet::factory(),
            'num_enregistrement' => $this->faker->unique()->randomNumber(),
            'date_debut_activite' => $this->faker->date(),
            'annee_demarrage' => $this->faker->year(),
            'ca_mensuel' => $this->faker->numberBetween(1000, 100000),
            'ca_annuel' => $this->faker->numberBetween(10000, 1000000),
            'ca_annee_passee' => $this->faker->numberBetween(10000, 1000000),
            'ca_annuel_passe' => $this->faker->numberBetween(10000, 1000000),
            'depenses_mensuelles' => $this->faker->numberBetween(500, 50000),
            'benefices_net_moyen' => $this->faker->numberBetween(500, 50000),
            'produits_services' => $this->faker->paragraph(),
            'activites_cles' => $this->faker->paragraph(),
            'besoin_ressources' => $this->faker->paragraph(),
            'partenaires_cles' => $this->faker->paragraph(),
            'structure_couts' => $this->faker->paragraph(),
            'sources_revenus' => $this->faker->paragraph(),
            'strategie_marketing' => $this->faker->paragraph(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
