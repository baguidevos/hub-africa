<?php

namespace Database\Factories;

use App\Models\DemandeAccompagnement;
use App\Models\Entrepreneur;
use App\Models\ProgrammeAccompagnement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class DemandeAccompagnementFactory extends Factory
{
    protected $model = DemandeAccompagnement::class;

    public function definition(): array
    {
        return [
            'entrepreneur_id' => Entrepreneur::factory(),
            'programme_accompagnement_id' => ProgrammeAccompagnement::factory(),
            'statut_acceptation' => $this->faker->boolean(),
            'commentaire' => $this->faker->paragraph(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
