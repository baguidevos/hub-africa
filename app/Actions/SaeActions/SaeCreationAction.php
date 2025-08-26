<?php

namespace App\Actions\SaeActions;

use App\Models\Sae;

class SaeCreationAction
{
    public static function createSae(array $data): int
    {
        if (isset($data['sae'])) {
            $sae = $data['sae'];
        } else {
            $sae = Sae::create([
                'email_sae' => $data['email_sae'],
                'nom_sae' => $data['nom_sae'],
                'nom_universite' => $data['nom_universite'],
                'logo' => $data['logo'],
                'vision' => $data['vision'],
                'mission' => $data['mission'],
                'objectifs' => $data['objectifs'],
                'services' => $data['services'],
                'description' => $data['description'],

            ])->id;
        }

        return $sae;
    }
}
