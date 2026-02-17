<?php

namespace App\Filament\Admin\Resources\Projets\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use AlperenErsoy\FilamentExport\Actions\FilamentExportHeaderAction;
use App\Filament\Admin\Resources\Projets\ProjetResource;
use App\Models\Projet;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProjetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->deferLoading()
            ->columns([
                TextColumn::make('entrepreneur')
                    ->label('Entrepreneur')
                    ->formatStateUsing(
                        fn($record) =>
                        $record->entrepreneur->nom . ' ' . $record->entrepreneur->prenom
                    )
                    ->searchable(['entrepreneur.nom', 'entrepreneur.prenom'])
                    ->sortable(),

                TextColumn::make('nom_du_projet')
                    ->label('Nom du projet')
                    ->searchable(isIndividual: true)
                    ->weight('bold')
                    ->color('primary')
                    ->placeholder('Projet sans nom'),

                TextColumn::make('domaine_projet')
                    ->label('Domaine')
                    ->searchable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('etape_actuelle')
                    ->label('Étape')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Idéation' => 'gray',
                        'Validation' => 'warning',
                        'Développement' => 'info',
                        'Commercialisation' => 'success',
                        'Expansion' => 'primary',
                        default => 'gray',
                    }),

                TextColumn::make('niveau_accompagnement')
                    ->label('Accompagnement')
                    ->searchable()
                    ->badge()
                    ->color('primary'),

                TextColumn::make('odd')
                    ->label('ODD')
                    ->searchable()
                    ->badge()
                    ->color('success')
                    ->placeholder('Non défini'),

                IconColumn::make('a_leve_des_fonds')
                    ->label('Financé')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('gray'),

                TextColumn::make('montant_levee_fonds')
                    ->label('Montant levé')
                    ->badge()
                    ->color('warning')
                    ->money('XOF')
                    ->numeric()
                    ->sortable()
                    ->toggleable()
                    ->visible(fn($record) => $record?->a_leve_des_fonds),

                TextColumn::make('montant_investi')
                    ->label('Apport personnel dans le projet')
                    ->money('XOF')
                    ->badge()
                    ->color('info')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('entrepreneur.profession')
                    ->label('Profession')
                    ->badge()
                    ->color('secondary')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Mis à jour le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('deleted_at')
                    ->label('Supprimé le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultGroup(
                Group::make('domaine_projet')
                    ->label('Domaine')
                    ->collapsible()
            )
            ->groups([
                Group::make('domaine_projet')
                    ->label('Domaine')
                    ->collapsible(),

                Group::make('etape_actuelle')
                    ->label('Étape actuelle')
                    ->collapsible(),

                Group::make('niveau_accompagnement')
                    ->label('Niveau d\'accompagnement')
                    ->collapsible(),

                Group::make('a_leve_des_fonds')
                    ->label('Financement')
                    ->collapsible()
                    ->getTitleFromRecordUsing(
                        fn($record) =>
                        $record->a_leve_des_fonds ? 'Projets financés' : 'Projets non financés'
                    ),

                Group::make('entrepreneur.profession')
                    ->label('Profession de l\'entrepreneur')
                    ->collapsible(),
            ])
            ->filters([
                TrashedFilter::make(),

                // SelectFilter::make('domaine_projet')
                //     ->label('Domaine du projet')
                //     ->options(fn () =>
                //         Projet::query()
                //             ->whereNotNull('domaine_projet')
                //             ->distinct()
                //             ->pluck('domaine_projet', 'domaine_projet')
                //             ->toArray()
                //     )
                //     ->multiple()
                //     ->searchable(),

                // SelectFilter::make('etape_actuelle')
                //     ->label('Étape actuelle')
                //     ->options([
                //         'Idéation' => 'Idéation',
                //         'Validation' => 'Validation',
                //         'Développement' => 'Développement',
                //         'Commercialisation' => 'Commercialisation',
                //         'Expansion' => 'Expansion',
                //     ])
                //     ->multiple(),

                // SelectFilter::make('niveau_accompagnement')
                //     ->label('Niveau d\'accompagnement')
                //     ->options(fn () =>
                //         Projet::query()
                //             ->whereNotNull('niveau_accompagnement')
                //             ->distinct()
                //             ->pluck('niveau_accompagnement', 'niveau_accompagnement')
                //             ->toArray()
                //     )
                //     ->multiple()
                //     ->searchable(),

                SelectFilter::make('a_leve_des_fonds')
                    ->label('Statut de financement')
                    ->options([
                        '1' => 'A levé des fonds',
                        '0' => 'N\'a pas levé de fonds',
                    ]),

                Filter::make('montant_levee_fonds')
                    ->label('Montant levé')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('montant_min')
                                    ->label('Montant min')
                                    ->numeric()
                                    ->prefix('XOF'),
                                TextInput::make('montant_max')
                                    ->label('Montant max')
                                    ->numeric()
                                    ->prefix('XOF'),
                            ]),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['montant_min'],
                                fn(Builder $query, $montant): Builder => $query->where('montant_levee_fonds', '>=', $montant),
                            )
                            ->when(
                                $data['montant_max'],
                                fn(Builder $query, $montant): Builder => $query->where('montant_levee_fonds', '<=', $montant),
                            );
                    }),

                // SelectFilter::make('odd')
                //     ->label('Objectifs de Développement Durable')
                //     ->options(fn () =>
                //         Projet::query()
                //             ->whereNotNull('odd')
                //             ->distinct()
                //             ->pluck('odd', 'odd')
                //             ->toArray()
                //     )
                //     ->multiple()
                //     ->searchable(),

                // Filter::make('created_at')
                //     ->label('Période de création')
                //     ->schema([
                //        DatePicker::make('created_from')
                //             ->label('Créé à partir du'),
                //        DatePicker::make('created_until')
                //             ->label('Créé jusqu\'au'),
                //     ])
                //     ->query(function (Builder $query, array $data): Builder {
                //         return $query
                //             ->when(
                //                 $data['created_from'],
                //                 fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                //             )
                //             ->when(
                //                 $data['created_until'],
                //                 fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                //             );
                //     }),

                SelectFilter::make('entrepreneur.profession')
                    ->label('Profession de l\'entrepreneur')
                    ->relationship('entrepreneur', 'profession')
                    ->multiple()
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Action::make('voir_livrable')
                    ->label('Voir livrables')
                    ->url(fn($record) =>
                        ProjetResource::getUrl(
                            'livrables',
                            ['record' => $record],
                            panel: filament()->getPanel('admin')->getId()
                        )),
                ViewAction::make()
                    ->color('info'),
                EditAction::make()
                    ->color('warning'),
                DeleteAction::make('Supprimer')
            ])
            ->headerActions([
                FilamentExportHeaderAction::make('exporter')
                    ->outlined()
                    ->disabled()
                    ->directDownload()
                    ->label('Exporter les projets')
                    ->icon(Heroicon::ArrowDownTray)
                    ->size('lg'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),

                    FilamentExportBulkAction::make('exporter_selection')
                        ->label('Exporter la sélection')
                        ->icon(Heroicon::ArrowDownTray),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }
}

// return $table
//     ->columns([
//         TextColumn::make('entrepreneur.nom')
//             ->numeric()
//             ->sortable(),
//         TextColumn::make('nom_du_projet')
//             ->searchable(isIndividual:true),
//         TextColumn::make('domaine_projet')
//             ->searchable(),
//         TextColumn::make('odd')
//             ->searchable(),
//         TextColumn::make('niveau_accompagnement')
//             ->searchable(),
//         IconColumn::make('a_leve_des_fonds')
//             ->boolean(),
//         TextColumn::make('montant_levee_fonds')
//             ->badge()
//             ->color('warning')
//             ->money('XOF')
//             ->numeric()
//             ->sortable(),
//         TextColumn::make('montant_investi')
//             ->money('XOF')
//             ->badge()
//             ->numeric()
//             ->sortable(),
//         TextColumn::make('created_at')
//             ->dateTime()
//             ->sortable()
//             ->toggleable(isToggledHiddenByDefault: true),
//         TextColumn::make('updated_at')
//             ->dateTime()
//             ->sortable()
//             ->toggleable(isToggledHiddenByDefault: true),
//         TextColumn::make('deleted_at')
//             ->dateTime()
//             ->sortable()
//             ->toggleable(isToggledHiddenByDefault: true),
//     ])
//     ->filters([
//         TrashedFilter::make(),
//     ])
//     ->recordActions([
//         ViewAction::make(),
//         EditAction::make(),
//     ])
//     ->toolbarActions([
//         BulkActionGroup::make([
//             DeleteBulkAction::make(),
//             ForceDeleteBulkAction::make(),
//             RestoreBulkAction::make(),
//         ]),
//     ]);
