<?php

namespace Database\Factories;

use App\Models\DemandeAccompagnement;
use App\Models\Notation;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotationFactory extends Factory
{
    protected $model = Notation::class;

    public function definition(): array
    {
        return [
            'demande_accompagnement_id' => DemandeAccompagnement::factory(),
            'note' => fake()->numberBetween(1, 5),
            'commentaire' => fake()->paragraph(2),
        ];
    }

    public function excellente(): static
    {
        return $this->state(fn (array $attributes) => [
            'note' => 5,
            'commentaire' => 'Excellente performance et résultats remarquables.',
        ]);
    }

    public function faible(): static
    {
        return $this->state(fn (array $attributes) => [
            'note' => fake()->numberBetween(1, 2),
            'commentaire' => 'Des améliorations sont nécessaires.',
        ]);
    }
}
