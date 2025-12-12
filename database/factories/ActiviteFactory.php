<?php

namespace Database\Factories;

use App\Models\Activite;
use App\Models\Evenement;
use App\Models\Sae;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActiviteFactory extends Factory
{
    protected $model = Activite::class;

    public function definition(): array
    {
        $dateDebut = fake()->dateTimeBetween('-30 days', '+60 days');
        $dateFin = (clone $dateDebut)->modify('+' . rand(1, 4) . ' hours');

        return [
            'evenement_id' => Evenement::factory(),
            'sae_id' => Sae::factory(),
            'titre' => fake()->sentence(4),
            'description' => fake()->paragraph(2),
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
            'lieu' => fake()->randomElement(['Salle A', 'Salle B', 'Auditorium', 'Salle de conférence', 'En ligne']),
        ];
    }
}
