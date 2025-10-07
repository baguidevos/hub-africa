<?php

namespace Database\Factories;

use App\Models\Form;
use App\Models\ProgrammeAccompagnement;
use App\Models\Formulaire;
use App\Models\Sae;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ProgrammeAccompagnementFactory extends Factory
{
    protected $model = ProgrammeAccompagnement::class;

    public function definition(): array
    {
        return [
            'sae_id' => Sae::factory(),
            'formulaire_id' => Form::factory(),
            'nom_du_programme' => $this->faker->sentence(),
            'description_du_programme' => $this->faker->paragraph(),
            'date_debut' => $this->faker->date(),
            'date_fin' => $this->faker->date(),
            'debut_inscription' => $this->faker->date(),
            'fin_inscription' => $this->faker->date(),
            'etat_de_fermeture' => $this->faker->boolean(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
