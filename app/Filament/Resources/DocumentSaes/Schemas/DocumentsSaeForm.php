<?php

namespace App\Filament\Resources\DocumentSaes\Schemas;

use App\Services\AuthServices;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class DocumentsSaeForm
{
    public static function configure(Schema $schema): Schema
    {
        $sae = AuthServices::AuthUserSae();
        return $schema
            ->components([
                TextInput::make('titre_document')
                    ->label('Nom du document')
                    ->afterStateUpdatedJs(
                        <<<'Js'
                    $set('text_du_lien', $state.toString()
                            .toLowerCase()
                            .trim()
                            .replace(/[^a-z0-9 -]/g, '')
                            .replace(/\s+/g, '-')
                            .replace(/-+/g, '-'))
                Js
                    )
                    ->required(),
                Select::make('type_document_sae_id')
                    ->label('Type de document')
                    ->relationship('typeDocumentSae', 'libelle',
                        modifyQueryUsing: fn(Builder $query) => $query->whereSaeId($sae->id))
                    ->required(),
                // TODO: La visibilité et le disk est a revoir
                FileUpload::make('chemin_document')
                    ->label('Choisir le document')
                    ->required()
                    ->disk('public')
                    ->preserveFilenames()
                    ->directory(fn() => str($sae->nom_sae)->slug()->append('/Documents_Sae'))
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
