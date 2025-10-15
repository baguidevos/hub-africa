<?php

namespace App\Filament\Admin\Resources\DemandeAccompagnements\Schemas;

use App\Enums\StatutDemandeEnum;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DemandeAccompagnementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations de la demande')
                    ->schema([
                        TextEntry::make('entrepreneur.nom')
                            ->label('Entrepreneur'),

                        TextEntry::make('programmeAccompagnement.nom_du_programme')
                            ->label('Programme d\'accompagnement'),

                        TextEntry::make('sae.nom_sae')
                            ->label('SAE'),

                        IconEntry::make('statut_demande')
                            ->label('Statut de la demande')
                            ->icon(fn (string $state): string => match ($state) {
                                StatutDemandeEnum::En_Attente->value => 'heroicon-o-clock',
                                StatutDemandeEnum::Accepte->value => 'heroicon-o-check-circle',
                                StatutDemandeEnum::Refuse->value => 'heroicon-o-x-circle',
                                default => 'heroicon-o-question-mark-circle',
                            })
                            ->color(fn (string $state): string => match ($state) {
                                StatutDemandeEnum::En_Attente->value => 'warning',
                                StatutDemandeEnum::Accepte->value => 'success',
                                StatutDemandeEnum::Refuse->value => 'danger',
                                default => 'gray',
                            }),

                        TextEntry::make('date_demande')
                            ->label('Date de demande')
                            ->date(),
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
