<?php

namespace App\Filament\Sae\Resources\Projets\Schemas;

use App\Models\Projet;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProjetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('entrepreneur_id')
                    ->relationship('entrepreneur', 'email')
                    ->searchable()
                    ->required(),

                FileUpload::make('logo'),

                FileUpload::make('affiche'),

                TextInput::make('problematique'),

                TextInput::make('presentation_produit_service'),

                TextInput::make('segments_clients'),

                TextInput::make('proposition_valeur'),

                TextInput::make('domaine_projet'),

                TextInput::make('odd')
                    ->label('ODD'),

                TextInput::make('resume_projet'),

                TextInput::make('pitch_projet'),

                TextInput::make('etape_actuelle'),

                TextInput::make('prochaines_etapes'),

                Checkbox::make('a_leve_des_fonds'),

                TextInput::make('montant_levee_fonds')
                    ->required()
                    ->numeric(),

                TextInput::make('montant_investi')
                    ->label('Apport personnel dans le projet')
                    ->numeric(),

                TextInput::make('ce_que_vous_avez_realise'),

                TextInput::make('blocages'),

                TextEntry::make('created_at')
                    ->label('Created Date')
                    ->state(fn (?Projet $record): string => $record?->created_at?->diffForHumans() ?? '-'),

                TextEntry::make('updated_at')
                    ->label('Last Modified Date')
                    ->state(fn (?Projet $record): string => $record?->updated_at?->diffForHumans() ?? '-'),
            ]);
    }
}
