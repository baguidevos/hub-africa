<?php

namespace App\Filament\Entrepreneur\Resources\DemandeAccompagnements\Schemas;

use App\Models\ProgrammeAccompagnement;
use App\Models\Sae;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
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
//                    ->relationship('entrepreneur', 'id')
                    ->default(fn() => Auth::guard('entrepreneur')->user()->id)
                    ->required(),
                Select::make('sae')
                    ->preload()
                    ->searchable()
                    ->label('Choisir le Sae')
                    ->options(Sae::pluck('saes.nom_sae', 'id'))
                    ->live(),
                Select::make('programme_accompagnement_id')
                    ->preload()
                    ->searchable()
                    ->options(function (Get $get){

                       return Sae::find($get('sae'))?->programmeAccompagnementActifs
                           ->pluck('nom_du_programme', 'id')->toArray();

                    })
//                    ->relationship('programmeAccompagnement', 'nom_du_programme')
                    ->required(),
                RichEditor::make('commentaire')
                    ->label('Votre message au SAE')
                    ->columnSpanFull()
            ]);
    }
}
