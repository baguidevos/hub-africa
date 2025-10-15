<?php

namespace App\Filament\Admin\Resources\DocumentsSaes\Schemas;

use App\Helper\CompoenentHelper;
use App\Models\Entrepreneur;
use App\Models\Sae;
use App\Services\AuthServices;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class DocumentsSaeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Relations')
                    ->schema([
                        Select::make('sae_id')
                            ->label('SAE')
                            ->relationship('sae', 'nom_sae',)
                            ->required()
                            ->searchable()
                            ->preload(),

                        Select::make('user_id')
                            ->label('Utilisateur')
                            ->relationship('user', 'name',
                                modifyQueryUsing: fn(Builder $query, Get $get) => $query->whereSaeId($get('sae_id')))
                            ->searchable()
                            ->preload(),

                        Select::make('type_document_sae_id')
                            ->label('Type de document')
                            ->relationship('typeDocumentSae', 'libelle',
                                modifyQueryUsing: fn(Builder $query, Get $get) => $query->whereSaeId($get('sae_id')))
                            ->required()
                            ->searchable()
                            ->preload(),
                    ])
                    ->columns(2),

                Section::make('Informations du document')
                    ->schema([
                        TextInput::make('titre_document')
                            ->label('Titre du document')
                            ->afterStateUpdatedJs(
                                <<<'Js'
                    $set('text_du_lien', $state.toString()
                            .toLowerCase()
                            .trim()
                            .replace(/[^a-z0-9 -]/g, '')
                            .replace(/\s+/g, '-')
                            .replace(/-+/g, '-'));
                    Js
                            )
                            ->required()
                            ->maxLength(255),
                        TextInput::make('text_du_lien')
                            ->label('Texte du lien')
                            ->maxLength(255),

                        CompoenentHelper::getFileUploadComponent(
                            fieldName: 'chemin_document',
                            directory: function (Get $get) {
                                $nom_sae = Sae::firstWhere('saes.id', $get('sae_id'))?->nom_sae;

                                return str($nom_sae)
                                    ->slug()
                                    ->append('/Documents_Sae')
                                    ->toString();
                            },
                            disk: 'public'
                        )
                            ->required()
                            ->label('Fichier')
                        ->columnSpanFull(),


                        TextInput::make('lien_drive')
                            ->label('Lien Google Drive')
                            ->columnSpanFull(),

                        Toggle::make('est_public')
                            ->label('Document public')
                            ->default(false),
                    ])
                    ->columns(2),
            ]);
    }
}
