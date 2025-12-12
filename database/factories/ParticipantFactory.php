<?php

namespace Database\Factories;

use App\Models\Evenement;
use App\Models\Entrepreneur;
use App\Models\Participant;
use Illuminate\Database\Eloquent\Factories\Factory;

class ParticipantFactory extends Factory
{
    protected $model = Participant::class;

    public function definition(): array
    {
        return [
            'evenement_id' => Evenement::factory(),
            'entrepreneur_id' => Entrepreneur::factory(),
            'statut_participation' => fake()->randomElement(['confirme', 'en_attente', 'annule', 'presente']),
        ];
    }
}
