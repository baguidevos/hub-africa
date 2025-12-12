<?php

namespace Database\Factories;

use App\Models\Evenement;
use App\Models\Sae;
use Illuminate\Database\Eloquent\Factories\Factory;

class EvenementFactory extends Factory
{
    protected $model = Evenement::class;

    public function definition(): array
    {
        $dateDebut = fake()->dateTimeBetween('-30 days', '+90 days');
        $dateFin = (clone $dateDebut)->modify('+' . rand(2, 10) . ' hours');

        return [
            'sae_id' => Sae::factory(),
            'titre' => fake()->catchPhrase(),
            'description' => fake()->paragraph(4),
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
            'lieu' => fake()->address(),
            'statut' => fake()->randomElement(['a_venir', 'en_cours', 'termine', 'annule']),
            'max_participants' => fake()->numberBetween(20, 300),
        ];
    }
}
