<?php

namespace Database\Factories;

use App\Models\DemandeAccompagnement;
use App\Models\Entrepreneur;
use App\Models\Sae;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class DemandeAccompagnementFactory extends Factory
{
    protected $model = DemandeAccompagnement::class;

    public function definition(): array
    {
        return [
            'statut_acceptation' => $this->faker->boolean(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'entrepreneur_id' => Entrepreneur::factory(),
            'programme_accompagnement_id' => Sae::factory(),
        ];
    }
}
