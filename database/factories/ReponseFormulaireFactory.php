<?php

namespace Database\Factories;

use App\Models\Entrepreneur;
use App\Models\Formulaire;
use App\Models\ReponseFormulaire;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ReponseFormulaireFactory extends Factory
{
    protected $model = ReponseFormulaire::class;

    public function definition(): array
    {
        return [
            'reponses' => $this->faker->words(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'formulaire_id' => Formulaire::factory(),
            'entrepreneur_id' => Entrepreneur::factory(),
        ];
    }
}
