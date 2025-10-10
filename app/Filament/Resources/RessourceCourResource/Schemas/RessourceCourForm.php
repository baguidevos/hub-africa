<?php

namespace App\Filament\Resources\RessourceCourResource\Schemas;

use App\Enums\TypeRessourceEnum;
use App\Models\RessourceCour;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class RessourceCourForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //                TextInput::make('chemin_de_la_ressource')
                //                    ->required(),
                //
                //                TextInput::make('lien_drive_de_la_ressource')
                //                    ->required(),
                //
                //                TextInput::make('type_de_la_ressource')
                //                    ->required(),
                //
                //                TextInput::make('cours_id')
                //                    ->required()
                //                    ->integer(),
                Group::make([
                    Repeater::make('ressources')
                        ->hiddenLabel()
                        ->addActionLabel('Ajouter une ressource')
//                        ->relationship('cour')
                        ->columnSpanFull()
                        ->table([
                            Repeater\TableColumn::make('Choisir la ressource (Fichier)'),
                            Repeater\TableColumn::make('Lien drive de la ressource'),
                            Repeater\TableColumn::make('Cour'),
                            Repeater\TableColumn::make('Type de la ressource'),
                        ])
                        ->compact()
                        ->schema([
                            FileUpload::make('chemin_de_la_ressource')
                                // ->placeholder('Parcourir')
                                ->preserveFilenames()
                                ->directory(fn (?RessourceCour $record) => 'cours/'.Auth::user()->sae->nom_sae.$record?->cour?->nom_du_cours)
                                ->visibility('public')
                                ->disk('public')
                                ->label('Votre ressource')->columnSpan(1),
                            //                            Grid::make([
                            TextInput::make('lien_drive_de_la_ressource')
                                ->label('Lien drive de la ressource')
                                ->aboveContent(Html::make(str('**Si le ressource existe sur google drive, renseigner**')
                                    ->markdown())
                                ),
                            Select::make('cour_id')
                                ->label('Cour')
                                ->preload()
                                ->searchable()
                                ->relationship('cour', 'nom_du_cours'),

                            Select::make('type_de_la_ressource')
                                ->label('Types de la ressource')
                                ->options(TypeRessourceEnum::class),
                            //                                ])
                        ]),
                ])->columnSpanFull(),

                //                TextEntry::make('created_at')
                //                    ->label('Created Date')
                //                    ->state(fn(?RessourceCour $record): string => $record?->created_at?->diffForHumans() ?? '-'),
                //
                //                TextEntry::make('updated_at')
                //                    ->label('Last Modified Date')
                //                    ->state(fn(?RessourceCour $record): string => $record?->updated_at?->diffForHumans() ?? '-'),
            ]);
    }
}
