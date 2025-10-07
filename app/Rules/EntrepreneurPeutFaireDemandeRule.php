<?php

namespace App\Rules;

use App\Models\Entrepreneur;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class EntrepreneurPeutFaireDemandeRule implements ValidationRule
{
    protected int $entrepreneurId;

    public function __construct(int $entrepreneurId)
    {
        $this->entrepreneurId = $entrepreneurId;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $entrepreneur = Entrepreneur::find($this->entrepreneurId);

        if (! $entrepreneur) {
            $fail('Entrepreneur non trouvé.');

            return;
        }

        if (! $entrepreneur->peutFaireNouvelleDemande()) {
            // Messages personnalisés selon le cas
            if ($entrepreneur->aDemandeNonRefusee()) {
                $fail('Vous avez déjà une demande en cours ou acceptée. Vous ne pouvez pas faire une nouvelle demande.');
            } elseif ($entrepreneur->aAccompagnementEnCours()) {
                $accompagnement = $entrepreneur->accompagnementEnCours();
                $nomProgramme = $accompagnement->programmeAccompagnement->nom_du_programme;
                $fail("Vous êtes actuellement dans le programme '{$nomProgramme}'. Vous ne pouvez pas faire de demande auprès d'un autre SAE.");
            }
        }
    }
}
