<?php

namespace Database\Seeders;

use App\Enums\TypeUserEnum;
use App\Models\Cour;
use App\Models\Entrepreneur;
use App\Models\ProgrammeAccompagnement;
use App\Models\Projet;
use App\Models\Sae;
use App\Models\TypeUser;
use App\Models\User;
use Illuminate\Support\Str;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{

    protected static ?string $password;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        collect(array_column(TypeUserEnum::cases(), 'value'))
            ->each(fn ($type_user) => TypeUser::firstOrCreate(['libelle' => $type_user]));

        $sae = \App\Models\Sae::factory()->create();

        User::firstOrCreate([
            'email' => "davidadmin@gmail.com",
        ], [
            'type_user_id' => TypeUser::count() > 0 ? TypeUser::inRandomOrder()->first()?->id : \App\Models\TypeUser::factory(),
            'sae_id' => $sae->id,
            'name' => "HIDA",
            'prenom' => "David",
            'telephone' => "+228 92407089",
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
        ]);
        User::firstOrCreate([
            'email' => "dambe@gmail.com",
        ], [
            'type_user_id' => TypeUser::whereLibelle(TypeUserEnum::Responsable->value)->first()->id,
            'sae_id' => $sae->id,
            'name' => "Douti",
            'prenom' => "Dam-be",
            'telephone' => "+228 92407089",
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
        ]);

        Sae::factory(5)->create();
        User::factory(10)->create();
        Entrepreneur::factory(10)->create();
        Projet::factory(10)->create();
        // ProgrammeAccompagnement::factory(5)->create();
        Cour::factory(10)->create();

        $this->call(PostSeeder::class);

    }
}

