<?php

namespace App\Filament\Admin\Resources\TypeSaes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TypeSaeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations générales')
                    ->schema([
                        TextEntry::make('libelle')
                            ->label('Libellé')
                            ->weight('bold')
                            ->size('lg'),

                        TextEntry::make('description')
                            ->label('Description')
                            ->markdown()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Statistiques')
                    ->schema([
                        TextEntry::make('saes_count')
                            ->label('Nombre de SAE associées')
                            ->state(fn ($record) => $record->saes()->count())
                            ->badge()
                            ->color('primary'),

                        TextEntry::make('entrepreneurs_count')
                            ->label('Total entrepreneurs')
                            ->state(function ($record) {
                                return $record->saes()
                                    ->withCount('entrepreneurs')
                                    ->get()
                                    ->sum('entrepreneurs_count');
                            })
                            ->badge()
                            ->color('info'),
                    ])
                    ->columns(3)
                    ->collapsible(),

                Section::make('Métadonnées')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Créé le')
                            ->dateTime(),

                        TextEntry::make('updated_at')
                            ->label('Modifié le')
                            ->dateTime(),

                        TextEntry::make('deleted_at')
                            ->label('Supprimé le')
                            ->dateTime()
                            ->placeholder('Non supprimé')
                            ->color('danger'),
                    ])
                    ->columns(3)
                    ->collapsible(),
            ]);
    }
}
