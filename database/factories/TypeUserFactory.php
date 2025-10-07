<?php

namespace Database\Factories;

use App\Models\TypeUser;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class TypeUserFactory extends Factory
{
    protected $model = TypeUser::class;

    public function definition(): array
    {
        return [
            'libelle' => $this->faker->jobTitle(),
            'description' => $this->faker->text(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
