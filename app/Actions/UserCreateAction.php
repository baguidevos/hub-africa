<?php

namespace App\Actions;

use App\Enums\TypeUserEnum;
use App\Models\TypeUser;
use App\Models\User;

class UserCreateAction
{

    public static function createUser(array $data, ?int $sae_id, TypeUserEnum $enum, ?int $requested_sae_id = null): User
    {

        return User::create([
            'name' => $data['name'],
            'prenom' => $data['first_name'],
            'email' => $data['email'],
            'password' => $data['password'], //Il reste les conditions d'utilisation
            'telephone' => '(' . $data['indicatif']->value . ')' . $data['telephone'],
            'genre' => $data['genre'],
            'profession' => $data['profession'] === 'Autre' ? ($data['autre_profession'] ?? 'Autre') : $data['profession'],
            'nationalite' => $data['nationalite'],
            'adresse' => $data['adresse'],
            'pays_residence' => $data['pays_residence'],
            'conditions_utilisation' => $data['conditions_utilisation'],
            'type_user_id' => TypeUser::firstWhere('libelle', $enum->value)['id'],
            'sae_id' => $sae_id ? intval($sae_id) : null,
            'requested_sae_id' => $requested_sae_id ? intval($requested_sae_id) : null,
        ]);
    }

}
