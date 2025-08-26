<?php

namespace Database\Seeders;

use App\Enums\TypeUserEnum;
use App\Models\TypeUser;
use Illuminate\Database\Seeder;

class TypeUserSeeder extends Seeder
{
    public function run(): void
    {
        $type_users = array_column(TypeUserEnum::cases(), 'value');
        foreach ($type_users as $type_user) {
            TypeUser::create([
                'libelle' => $type_user,
            ]);
        }
    }
}
