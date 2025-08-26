<?php

namespace Database\Factories;

use App\Models\ProgrammeAccompagnement;
use App\Models\Sae;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ProgrammeAccompagnementFactory extends Factory
{
    protected $model = ProgrammeAccompagnement::class;

    public function definition(): array
    {
        return [
            'date_debut' => Carbon::now(),
            'date_fin' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'sae_id' => Sae::factory(),
        ];
    }
}
