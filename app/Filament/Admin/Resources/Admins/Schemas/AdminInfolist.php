<?php

namespace App\Filament\Admin\Resources\Admins\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AdminInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations personnelles')
                    ->schema([
                        TextEntry::make('nom')
                            ->label('Nom'),

                        TextEntry::make('prenom')
                            ->label('Prénom'),

                        TextEntry::make('email')
                            ->label('Email')
                            ->copyable(),

                        IconEntry::make('email_verified_at')
                            ->label('Email vérifié')
                            ->boolean()
                            ->trueIcon('heroicon-o-check-badge')
                            ->falseIcon('heroicon-o-x-mark')
                            ->trueColor('success')
                            ->falseColor('danger'),

                        TextEntry::make('email_verified_at')
                            ->label('Vérifié le')
                            ->dateTime()
                            ->placeholder('Non vérifié'),
                    ])
                    ->columns(2),

                Section::make('Contact')
                    ->schema([
                        TextEntry::make('indicatif')
                            ->label('Indicatif')
                            ->badge()
                            ->color('primary'),

                        TextEntry::make('telephone')
                            ->label('Téléphone')
                            ->placeholder('Non renseigné'),

                        TextEntry::make('full_phone')
                            ->label('Téléphone complet')
                            ->state(fn ($record) => $record->telephone ? $record->indicatif . ' ' . $record->telephone : 'Non renseigné'),
                    ])
                    ->columns(2),

                Section::make('Rôle et statuts')
                    ->schema([
                        TextEntry::make('role')
                            ->label('Rôle')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'admin' => 'danger',
                                'manager' => 'warning',
                                'entrepreneur' => 'success',
                                'formateur' => 'info',
                                'consultant' => 'primary',
                                'user' => 'gray',
                                default => 'secondary',
                            })
                            ->placeholder('Aucun rôle'),

                        IconEntry::make('is_active')
                            ->label('Compte actif')
                            ->boolean(),

                        IconEntry::make('statut_approbation')
                            ->label('Compte approuvé')
                            ->boolean(),
                    ])
                    ->columns(3),

                Section::make('Informations système')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Créé le')
                            ->dateTime(),

                        TextEntry::make('updated_at')
                            ->label('Modifié le')
                            ->dateTime(),

                        TextEntry::make('remember_token')
                            ->label('Token de connexion')
                            ->placeholder('Aucun')
                            ->limit(20),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }
}
