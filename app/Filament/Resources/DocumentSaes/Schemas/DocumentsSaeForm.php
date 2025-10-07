<?php

namespace App\Filament\Resources\DocumentSaes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class DocumentsSaeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('titre_document')
                    ->label('Nom du document')
                    ->afterStateUpdatedJs(<<<'Js'
                    $set('text_du_lien', $state)
Js
                    )
                    ->required(),
                Select::make('type_document_sae_id')
                    ->label('Type de document')
                    ->relationship('type_de_document', 'libelle')
                    ->required(),
                // TODO: La visibilité et le disk est a revoir
                FileUpload::make('chemin_document')
                    ->label('Choisir le document')
                    ->required()
                    ->disk('public')
                    ->preserveFilenames()
                    ->directory(fn()=> 'livrables_saes'.'/'.Auth::user()->sae->nom_sae)
                    ->visibility('public')
                    ->validationMessages(['required' => 'Le fichier est obligatoire'])
                    ->columnSpanFull(),
                TextInput::make('text_du_lien')
                    ->label('Le texte qui s\'affichera pour les internautes')
                    ->belowContent('Ceci est rempli automatiquement')
                    ->readOnly(),
                TextInput::make('lien_drive')
                    ->label('Lien drive si le fichier est sur google drive')
                    ->belowContent('Coller le lien drive'),
                Toggle::make('est_public')
                    ->label('Est public ?')
                    ->belowContent('Cocher si vous voulez rendre le document public')

            ]);
    }
}
