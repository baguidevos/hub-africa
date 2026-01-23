<?php

namespace App\Filament\Sae\Resources\FormResponses\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FormResponseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations générales')
                    ->schema([
                        TextEntry::make('form.title')
                            ->label('Formulaire'),
                        TextEntry::make('entrepreneur.nom_complet')
                            ->label('Entrepreneur')
                            ->placeholder('N/A'),
                        TextEntry::make('submitted_at')
                            ->label('Date de soumission')
                            ->dateTime(),
                        IconEntry::make('is_complete')
                            ->label('Complet')
                            ->boolean(),
                    ])->columns(2),

                Section::make('Détails du répondant')
                    ->schema([
                        TextEntry::make('respondent_name')
                            ->label('Nom')
                            ->placeholder('Non spécifié'),
                        TextEntry::make('respondent_email')
                            ->label('Email')
                            ->placeholder('Non spécifié'),
                        TextEntry::make('ip_address')
                            ->label('Adresse IP'),
                        TextEntry::make('user_agent')
                            ->label('Navigateur / Système')
                            ->limit(50),
                    ])->columns(2)->collapsible(),

                Section::make('Réponses au formulaire')
                    ->schema([
                        ViewEntry::make('answers_view')
                            ->view('components.voir_formulaire_rempli', fn ($record) => compact('record'))
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
