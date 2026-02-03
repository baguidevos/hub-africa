<?php

// namespace App\Filament\Entrepreneur\Resources\DemandeAccompagnements\Schemas;

// use App\Models\ProgrammeAccompagnement;
// use App\Models\Sae;
// use Filament\Forms\Components\Hidden;
// use Filament\Forms\Components\RichEditor;
// use Filament\Forms\Components\Select;
// use Filament\Forms\Components\Textarea;
// use Filament\Forms\Components\TextInput;
// use Filament\Forms\Components\Toggle;
// use Filament\Schemas\Components\Utilities\Get;
// use Filament\Schemas\Components\Utilities\Set;
// use Filament\Schemas\Schema;
// use Illuminate\Support\Facades\Auth;

// class DemandeAccompagnementForm
// {
//     public static function configure(Schema $schema): Schema
//     {
//         return $schema
//             ->components([
//                 Hidden::make('entrepreneur_id')
// //                    ->relationship('entrepreneur', 'id')
//                     ->default(fn() => Auth::guard('entrepreneur')->user()->id)
//                     ->required(),
//                 Select::make('sae')
//                     ->preload()
//                     ->searchable()
//                     ->label('Choisir le Sae')
//                     ->options(Sae::pluck('saes.nom_sae', 'id'))
//                     ->live(),
//                 Select::make('programme_accompagnement_id')
//                     ->preload()
//                     ->searchable()
//                     ->options(function (Get $get){

//                        return Sae::find($get('sae'))?->programmeAccompagnementActifs
//                            ->pluck('nom_du_programme', 'id');

//                     })
// //                    ->relationship('programmeAccompagnement', 'nom_du_programme')
//                     ->required(),
//                 RichEditor::make('commentaire')
//                     ->label('Votre message au SAE')
//                     ->columnSpanFull()
//             ]);
//     }
// }

namespace App\Filament\Entrepreneur\Resources\DemandeAccompagnements\Schemas;

use App\Models\Entrepreneur;
use App\Models\Sae;
use Closure;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class DemandeAccompagnementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('entrepreneur_id')
                    ->default(fn () => Auth::guard('entrepreneur')->user()->id)
                    ->required(),

                Select::make('sae_id')  // NOUVEAU : ajout du champ sae_id
                    ->preload()
                    ->searchable()
                    ->label('Choisir le SAE')
                    ->options(Sae::pluck('nom_sae', 'id'))
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set) {
                        // Reset le programme quand on change de SAE
                        $set('programme_accompagnement_id', null);
                    })
                    // VALIDATION MÉTIER PRINCIPALE
                    ->rules([
                        fn (Get $get, $operation): Closure => function (string $attribute, $value, Closure $fail) use ($get, $operation) {
                            $entrepreneurId = $get('entrepreneur_id');
                            $entrepreneur = Entrepreneur::find($entrepreneurId);

                            if (! $entrepreneur) {
                                $fail('Entrepreneur non trouvé.');

                                return;
                            }

                            // Vérifier si l'entrepreneur peut faire une nouvelle demande
                            if ($operation == 'create') {

                                if (! $entrepreneur->peutFaireNouvelleDemande()) {
                                    if ($entrepreneur->aDemandeNonRefusee()) {
                                        $fail('❌ Vous avez déjà une demande en cours ou acceptée. Vous ne pouvez pas faire une nouvelle demande tant qu\'elle n\'est pas refusée.');
                                    } elseif ($entrepreneur->aAccompagnementEnCours()) {
                                        $accompagnement = $entrepreneur->accompagnementEnCours();
                                        $nomProgramme = $accompagnement->programmeAccompagnement->nom_du_programme;
                                        $nomSae = $accompagnement->programmeAccompagnement->sae->nom_sae;
                                        $fail("🚫 Vous êtes actuellement dans le programme '{$nomProgramme}' du SAE '{$nomSae}'. Vous ne pouvez pas faire de demande auprès d'un autre SAE tant que votre accompagnement n'est pas terminé.");
                                    }
                                }
                            }
                        },
                    ]),

                Select::make('programme_accompagnement_id')
                    ->preload()
                    ->searchable()
                    ->label('Programme d\'accompagnement')
                    ->options(function (Get $get) {
                        $saeId = $get('sae_id');  // CHANGÉ : utilise maintenant sae_id au lieu de sae
                        if (! $saeId) {
                            return [];
                        }

                        return \App\Models\ProgrammeAccompagnement::where('sae_id', $saeId)
                            ->where('etat_de_fermeture', false)
                            ->pluck('nom_du_programme', 'id');
                    })
                    ->required()
                    ->disabled(fn (Get $get): bool => ! $get('sae_id'))  // CHANGÉ : sae_id au lieu de sae
                    ->live(),

                MarkdownEditor::make('commentaire')
                    ->label('Votre message au SAE')
                    ->columnSpanFull()
                    ->required()
                    ->maxLength(2000)
                    // ->toolbarButtons([
                    //     'bold',
                    //     'italic',
                    //     'underline',
                    //     'bulletList',
                    //     'orderedList',
                    //     'undo',
                    //     'redo',
                    // ])
                    ->placeholder('Décrivez votre projet, vos besoins et pourquoi vous souhaitez intégrer ce programme d\'accompagnement...'),
            ]);
    }
}

/*
 * CHANGEMENTS APPORTÉS AU CODE ORIGINAL :
 *
 * 1. AJOUT du champ 'sae_id' :
 *    - Nouveau Select pour choisir le SAE
 *    - Options chargées depuis Sae::pluck('nom_sae', 'id')
 *    - Validation métier intégrée directement dans ce champ
 *
 * 2. MODIFICATION du champ 'programme_accompagnement_id' :
 *    - La fonction options() utilise maintenant $get('sae_id') au lieu de $get('sae')
 *    - Le champ est disabled si aucun sae_id n'est sélectionné
 *    - Reset automatique quand on change de SAE
 *
 * 3. AJOUT de validation métier complète :
 *    - Vérification que l'entrepreneur peut faire une demande
 *    - Messages d'erreur spécifiques selon la situation
 *    - Contrôle des demandes existantes non refusées
 *    - Contrôle des accompagnements en cours
 *
 * 4. AMÉLIORATIONS UX :
 *    - Messages d'erreur avec emojis pour plus de clarté
 *    - Placeholder explicatif pour le commentaire
 *    - Limitation de la toolbar RichEditor
 *    - Longueur max du commentaire
 *
 * PRÉREQUIS POUR QUE CE CODE FONCTIONNE :
 *
 * 1. Ajouter les colonnes à la table demande_accompagnements :
 *    - sae_id (foreign key vers saes)
 *    - statut (enum: en_attente, acceptee, refusee)
 *    - date_demande (timestamp)
 *
 * 2. Créer la table accompagnements_actifs pour tracker les accompagnements en cours
 *
 * 3. Ajouter les méthodes au modèle Entrepreneur :
 *    - aDemandeNonRefusee(): bool
 *    - aAccompagnementEnCours(): bool
 *    - peutFaireNouvelleDemande(): bool
 *    - accompagnementEnCours(): ?AccompagnementActif
 *
 * 4. Mettre à jour le modèle DemandeAccompagnement :
 *    - Ajouter sae_id, statut, date_demande dans $fillable
 *    - Ajouter la relation sae(): BelongsTo
 *
 * Voir les autres fichiers générés pour l'implémentation complète.
 */
