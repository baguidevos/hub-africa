<?php

namespace Database\Factories;

use App\Models\Formulaire;
use App\Models\Sae;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class FormulaireFactory extends Factory
{
    protected $model = Formulaire::class;

    public function definition(): array
    {
        return [
            'sae_id' => Sae::factory(),
            'titre_formulaire' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'image' => $this->faker->imageUrl(),
            'fichiers' => json_encode([$this->faker->word()]),
            'statut_archivage' => $this->faker->boolean(),
            'corps' => json_encode(['question' => $this->faker->sentence()]),
            'sections' => json_encode(['title' => $this->faker->sentence()]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
