<?php

namespace Database\Factories;

use App\Models\AccompagnementActif;
use App\Models\Entrepreneur;
use App\Models\ProgrammeAccompagnement;
use App\Models\Sae;
use Illuminate\Database\Eloquent\Factories\Factory;

class AccompagnementActifFactory extends Factory
{
    protected $model = AccompagnementActif::class;

    public function definition(): array
    {
        $dateDebut = fake()->dateTimeBetween('-180 days', '-30 days');
        $dateFinPrevue = (clone $dateDebut)->modify('+' . rand(90, 365) . ' days');

        return [
            'entrepreneur_id' => Entrepreneur::factory(),
            'sae_id' => Sae::factory(),
            'programme_accompagnement_id' => ProgrammeAccompagnement::factory(),
            'date_debut' => $dateDebut,
            'date_fin_prevue' => $dateFinPrevue,
            'date_fin_reelle' => fake()->boolean(30) ? fake()->dateTimeBetween($dateDebut, 'now') : null,
            'statut' => fake()->randomElement(['en_cours', 'termine', 'suspendu', 'annule']),
        ];
    }

    public function enCours(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'en_cours',
            'date_fin_reelle' => null,
        ]);
    }

    public function termine(): static
    {
        return $this->state(function (array $attributes) {
            $dateDebut = $attributes['date_debut'] ?? now()->subMonths(6);
            $dateFinReelle = fake()->dateTimeBetween($dateDebut, 'now');

            return [
                'statut' => 'termine',
                'date_fin_reelle' => $dateFinReelle,
            ];
        });
    }
}
