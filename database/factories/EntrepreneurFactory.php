<?php

namespace Database\Factories;

use App\Models\Entrepreneur;
use App\Models\Sae;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EntrepreneurFactory extends Factory
{
    protected $model = Entrepreneur::class;

    public function definition(): array
    {
        return [
            'sae_id' => Sae::factory(),
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'genre' => $this->faker->randomElement(['male', 'female']),
            'telephone' => $this->faker->phoneNumber(),
            'profession' => $this->faker->jobTitle(),
            'nationalite' => $this->faker->country(),
            'adresse' => $this->faker->address(),
            'pays_residence' => $this->faker->country(),
            'statut_professionnel' => $this->faker->jobTitle(),
            'niveau_etude' => $this->faker->word(),
            'domaine_etude' => $this->faker->word(),
            'passions' => $this->faker->sentence(),
            'realisations_personnelles' => $this->faker->paragraph(),
            'motivation_projet' => $this->faker->paragraph(),
            'plus_grande_faiblesse' => $this->faker->sentence(),
            'remember_token' => Str::random(10),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Entrepreneur $entrepreneur) {
            if (Sae::count() > 0) {
                $entrepreneur->saes()->attach(Sae::inRandomOrder()->first()->id, ['rejoint_le' => now()]);
            }
        });
    }
}
