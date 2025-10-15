<?php

namespace App\Filament\Admin\Resources\DocumentsSaes\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DocumentsSaeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations du document')
                    ->schema([
                        TextEntry::make('titre_document')
                            ->label('Titre du document'),

                        TextEntry::make('sae.nom')
                            ->label('SAE'),

                        TextEntry::make('typeDocumentSae.libelle')
                            ->label('Type de document'),

                        TextEntry::make('user.name')
                            ->label('Utilisateur')
                            ->placeholder('Non assigné'),
                    ])
                    ->columns(2),

                Section::make('Fichier et liens')
                    ->schema([
                        TextEntry::make('chemin_document')
                            ->label('Chemin du fichier')
                            ->url(fn ($record) => asset('storage/' . $record->chemin_document))
                            ->openUrlInNewTab(),

                        TextEntry::make('text_du_lien')
                            ->label('Texte du lien')
                            ->placeholder('Non défini'),

                        TextEntry::make('lien_drive')
                            ->label('Lien Google Drive')
                            ->url(fn($record) => $record->lien_drive)
                            ->openUrlInNewTab()
                            ->placeholder('Non défini'),

                        IconEntry::make('est_public')
                            ->label('Document public')
                            ->boolean(),
                    ])
                    ->columns(2),

                Section::make('Métadonnées')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Créé le')
                            ->dateTime(),

                        TextEntry::make('updated_at')
                            ->label('Modifié le')
                            ->dateTime(),
                    ])
                    ->columns(2),
            ]);
    }
}
