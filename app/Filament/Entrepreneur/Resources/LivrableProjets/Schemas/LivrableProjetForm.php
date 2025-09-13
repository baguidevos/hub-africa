<?php

namespace App\Filament\Entrepreneur\Resources\LivrableProjets\Schemas;

use App\Models\TypeLivrableEntrepreneur;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class LivrableProjetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->columnSpanFull()
                    ->components([
                        TextInput::make('titre_livrable')
                            ->label('Nom du livrable')
                            ->required(),
                        Select::make('type_livrable_entrepreneur_id')
                            ->label('Type Livrable')
                            ->searchable()
                            ->reactive()
                            ->options(TypeLivrableEntrepreneur::pluck('libelle', 'id'))
                            ->belowContent(
                                fn($get) =>
                                TypeLivrableEntrepreneur::find($get('type_livrable_entrepreneur_id'))?->est_obligatoire ? TextEntry::make('content')->hiddenLabel()->state('**Ce doc est obligatoire**')->color('danger') : ''
                            )
                            ->required(fn($get) => TypeLivrableEntrepreneur::find($get('type_livrable_entrepreneur_id'))?->est_obligatoire),
                        TextInput::make('lien_drive')
                            ->nullable(),
                    ]),
                FileUpload::make('chemin_livrable')
                    ->label('Livrable')
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn($record) => dd($record))
                    ->directory(
                        function ($record) {
                            dd($record);
                            if (Filament::getCurrentPanel()->getId() == "coachs") {
                                $nom_sae = Auth::user()->sae->nom_sae;

                                return "Livrable_projet/" . $nom_sae . "/";
                            }
                        }
                    )
                    ->columnSpanFull(),
                //                TextInput::make('text_du_lien')
                //                ->nullable(),
            ]);
    }
}
