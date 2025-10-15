<?php

namespace App\Filament\Admin\Resources\RessourceCours\Schemas;

use App\Enums\TypeRessourceEnum;
use App\Filament\Resources\RessourceCourResource\Schemas\RessourceCourForm;
use App\Models\Cour;
use App\Models\RessourceCour;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class RessourceCoursForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    Repeater::make('ressources')
                        ->hiddenLabel()
                        ->addActionLabel('Ajouter une ressource')
//                        ->relationship('cour',)
                        ->columnSpanFull()
                        ->table([
                            Repeater\TableColumn::make('Choisir la ressource (Fichier)'),
                            Repeater\TableColumn::make('Lien drive de la ressource'),
                            Repeater\TableColumn::make('Cour'),
                            Repeater\TableColumn::make('Type de la ressource'),
                        ])
//                ->compact()
                        ->schema([
                            Select::make('cour_id')
                                ->label('Cour')
                                ->preload()
                                ->searchable()
                                ->relationship('cour', 'nom_du_cours')
                                ->getOptionLabelFromRecordUsing(fn($record) => $record->nom_du_cours . " - ({$record->sae->nom_sae})"),
                            FileUpload::make('chemin_de_la_ressource')
                                // ->placeholder('Parcourir')
                                ->preserveFilenames()
                                ->live(onBlur: true)
                                ->directory(function (Get $get) {
                                    /**
                                     * @var Cour $cour
                                     */
                                    $cour = Cour::firstWhere('id', $get('cour_id'));
                                    $sae = $cour->sae;
                                    return str($sae?->nom_sae)
                                        ->slug()
                                        ->append('/Cours' . $cour?->nom_du_cours);
                                })
                                ->visibility('public')
                                ->disk('public')
                                ->label('Votre ressource')->columnSpan(1),
                            //                            Grid::make([
                            TextInput::make('lien_drive_de_la_ressource')
                                ->label('Lien drive de la ressource')
                                ->aboveContent(Html::make(str('**Si le ressource existe sur google drive, renseigner**')
                                    ->markdown())
                                ),

                            Select::make('type_de_la_ressource')
                                ->label('Types de la ressource')
                                ->options(TypeRessourceEnum::class),
                            //                                ])
                        ]),
                ])->columnSpanFull()
            ]);
    }
}
