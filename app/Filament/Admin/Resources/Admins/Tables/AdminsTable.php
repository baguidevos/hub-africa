<?php

namespace App\Filament\Admin\Resources\Admins\Tables;

use App\Enums\AdminEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class AdminsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->deferLoading()
            ->columns([
                TextColumn::make('nom')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('prenom')
                    ->label('Prénom')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('telephone')
                    ->label('Téléphone')
                    ->formatStateUsing(fn($record) => ($record->indicatif?->value ?? '') . ' ' . $record->telephone)
                    ->searchable(['telephone'])
                    ->sortable(),

                SelectColumn::make('role')
                    ->label('Rôle')
                    //                    ->selectablePlaceholder(false)
                    ->placeholder('Changer le rôle')
                    ->options(AdminEnum::class),

                IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),

                IconColumn::make('statut_approbation')
                    ->label('Approuvé')
                    ->boolean(),

                IconColumn::make('email_verified_at')
                    ->label('Email vérifié')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-x-mark')
                    ->trueColor('success')
                    ->falseColor('danger'),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Rôle')
                    ->options([
                        'admin' => 'Administrateur',
                        'manager' => 'Manager',
                        'entrepreneur' => 'Entrepreneur',
                        'formateur' => 'Formateur',
                        'consultant' => 'Consultant',
                        'user' => 'Utilisateur',
                    ]),

                TernaryFilter::make('is_active')
                    ->label('Compte actif')
                    ->placeholder('Tous les comptes')
                    ->trueLabel('Actifs uniquement')
                    ->falseLabel('Inactifs uniquement'),

                TernaryFilter::make('statut_approbation')
                    ->label('Statut d\'approbation')
                    ->placeholder('Tous les statuts')
                    ->trueLabel('Approuvés uniquement')
                    ->falseLabel('Non approuvés'),

                TernaryFilter::make('email_verified_at')
                    ->label('Email vérifié')
                    ->placeholder('Tous')
                    ->trueLabel('Vérifiés uniquement')
                    ->falseLabel('Non vérifiés')
                    ->queries(
                        true: fn($query) => $query->whereNotNull('email_verified_at'),
                        false: fn($query) => $query->whereNull('email_verified_at'),
                    ),

                SelectFilter::make('indicatif')
                    ->label('Pays')
                    ->options([
                        '+228' => 'Togo (+228)',
                        '+33' => 'France (+33)',
                        '+221' => 'Sénégal (+221)',
                        '+225' => 'Côte d\'Ivoire (+225)',
                        '+229' => 'Bénin (+229)',
                        '+226' => 'Burkina Faso (+226)',
                        '+223' => 'Mali (+223)',
                        '+227' => 'Niger (+227)',
                        '+224' => 'Guinée (+224)',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
