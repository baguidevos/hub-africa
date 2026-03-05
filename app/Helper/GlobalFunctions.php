<?php

declare(strict_types=1);

namespace App\Helper;

use App\Models\Entrepreneur;
use App\Services\AuthServices;
use Closure;

final class GlobalFunctions
{
    /**
     * @return Closure
     *                 Formate le chemin du livrable de l'entrepreneur connecté.
     */
    public static function getEntrepreneurLivrablePath(): Closure
    {

        return function () {
            $entrepreneur = AuthServices::AuthEntrepreneur();
            $nom_sae = $entrepreneur->sae?->nom_sae;

            return str($nom_sae)
                ->slug()
                ->append('/Livrable_projet/'.str($entrepreneur->nom_complet)->slug(separator:'_'))
                ->toString();
        };
    }

    

    /**
     * @return Closure
     *                 Formate le chemin du livrable de l'entrepreneur côté sae et coach.
     */
    public static function getEntrepreneurLivrablePathSaeAndCoachSide(): Closure
    {

        return function (Entrepreneur $entrepreneur) {
            $user = AuthServices::AuthUser();
            $nom_sae = $user->sae?->nom_sae;

            return str($nom_sae)
                ->slug()
                ->append('/Livrable_projet/'.str($entrepreneur->nom_complet)->slug(separator:'_'))
                ->toString();
        };
    }
}
