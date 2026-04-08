<?php

namespace Database\Factories;

use App\Models\Sae;
use App\Models\TypeSae;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class SaeFactory extends Factory
{
    protected $model = Sae::class;

    public function definition(): array
    {
        return [
            'nom_sae' => $this->faker->company(),
            'nom_universite' => $this->faker->company(),
            'email_sae' => $this->faker->unique()->companyEmail(),
            'logo' => $this->faker->imageUrl(),
            'vision' => $this->faker->sentence(),
            'mission' => $this->faker->paragraph(),
            'objectifs' => $this->faker->paragraph(),
            'services' => $this->faker->paragraph(),
            'description' => $this->faker->text(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Sae $sae) {
            if (TypeSae::count() > 0) {
                $sae->typeSaes()->attach(TypeSae::inRandomOrder()->first());
            }
        });
    }
}
