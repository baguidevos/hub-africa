<?php

namespace Database\Factories;

use App\Models\Sae;
use App\Models\SaeType;
use App\Models\TypeSae;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class SaeTypeFactory extends Factory
{
    protected $model = SaeType::class;

    public function definition(): array
    {
        return [
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'sae_id' => Sae::factory(),
            'type_sae_id' => TypeSae::factory(),
        ];
    }
}
