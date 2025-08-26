<?php

namespace Database\Factories;

use App\Models\Formulaire;
use App\Models\ProgrammeAccompagnement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class FormulaireFactory extends Factory
{
    protected $model = Formulaire::class;

    public function definition(): array
    {
        return [
            'titre_formulaire' => $this->faker->word(),
            'description' => $this->faker->text(),
            'image' => $this->faker->word(),
            'fichiers' => $this->faker->words(),
            'statut_archivage' => $this->faker->boolean(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'programme_accompagnement_id' => ProgrammeAccompagnement::factory(),
        ];
    }
}
