<?php

namespace Database\Factories;

use App\Models\Sae;
use App\Models\TypeUser;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type_user_id' => TypeUser::count() > 0 ? TypeUser::inRandomOrder()->first()?->id : \App\Models\TypeUser::factory(),
            'sae_id' => Sae::count() > 0 ? Sae::inRandomOrder()->first()?->id : \App\Models\Sae::factory(),
            'name' => fake()->lastName(),
            'prenom' => fake()->firstName(),
            'email' => fake()->unique()->safeEmail(),
            'telephone' => fake()->unique()->phoneNumber(),
            'genre' => fake()->randomElement(['male', 'female']),
            'is_active' => fake()->boolean(),
            'statut_approbation' => fake()->boolean(),
            'profession' => fake()->jobTitle(),
            'nationalite' => fake()->country(),
            'adresse' => fake()->address(),
            'pays_residence' => fake()->country(),
            'conditions_utilisation' => true,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
