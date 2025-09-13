<?php

namespace Database\Factories;

use App\Models\Sae;
use App\Models\TypeLivrableEntrepreneur;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class TypeLivrableEntrepreneurFactory extends Factory
{
    protected $model = TypeLivrableEntrepreneur::class;

    public function definition(): array
    {
        return [
            'libelle' => $this->faker->word(),
            'est_obligatoire' => $this->faker->boolean(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'sae_id' => Sae::factory(),
        ];
    }
}
