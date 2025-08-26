<?php

namespace Database\Factories;

use App\Models\DemandeAccompagnment;
use App\Models\Entrepreneur;
use App\Models\ProgrammeAccompagnement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class DemandeAccompagnmentFactory extends Factory
{
    protected $model = DemandeAccompagnment::class;

    public function definition(): array
    {
        return [
            'message' => $this->faker->word(),
            'statut_acceptation' => $this->faker->boolean(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'entrepreneur_id' => Entrepreneur::factory(),
            'programme_accompagnement_id' => ProgrammeAccompagnement::factory(),
        ];
    }
}
