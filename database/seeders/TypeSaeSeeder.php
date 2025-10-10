<?php

namespace Database\Seeders;

use App\Models\TypeSae;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TypeSaeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $type_saes = ['Pépinière', 'Couveuse', 'Incubateur', 'Accélérateur', 'Espace Coworking'];
        foreach ($type_saes as $type_sae) {
            TypeSae::create([
                'libelle' => $type_sae,
                'description' => fake()->paragraphs(),
            ]);
        }
    }
}
