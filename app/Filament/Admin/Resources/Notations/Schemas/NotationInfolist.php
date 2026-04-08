<?php

namespace App\Filament\Admin\Resources\Notations\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NotationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    Section::make('Informations de la notation')
                        ->schema([
                            TextEntry::make('demandeAccompagnement.entrepreneur.nom')
                                ->label('Entrepreneur'),

                            TextEntry::make('demandeAccompagnement.programmeAccompagnement.nom_du_programme')
                                ->label('Programme d\'accompagnement'),

                            TextEntry::make('score')
                                ->label('Score')
                                ->badge()
                                ->color(fn (string $state): string => match ((int) $state) {
                                    1, 2 => 'danger',
                                    3 => 'warning',
                                    4, 5 => 'success',
                                    default => 'gray',
                                })
                                ->formatStateUsing(fn (string $state): string => $state.'/5'),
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
                ]),

                Section::make('Évaluations détaillées')
                    ->schema([
                        TextEntry::make('feedback')
                            ->label('Feedback')
                            ->markdown(),

                        TextEntry::make('observations')
                            ->label('Observations')
                            ->markdown(),

                        TextEntry::make('actions_correctives')
                            ->label('Actions correctives')
                            ->markdown(),
                    ]),

            ]);
    }
}
