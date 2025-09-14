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
            'sae_id' => Sae::factory(),
            'libelle' => $this->faker->sentence(3),
            'est_obligatoire' => $this->faker->boolean(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
