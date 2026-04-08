<?php

namespace App\Filament\Sae\Resources\FormResponses\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Infolists\Components\ViewEntry;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FormResponsesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('form.title')
                    ->label('Formulaire')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('entrepreneur.nom_complet')
                    ->label('Entrepreneur')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('respondent_name')
                    ->label('Nom du répondant')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('respondent_email')
                    ->label('Email du répondant')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('submitted_at')
                    ->label('Soumis le')
                    ->dateTime()
                    ->sortable(),
                IconColumn::make('is_complete')
                    ->label('Complet')
                    ->boolean()
                    ->sortable(),

            ])
            ->filters([
                SelectFilter::make('form_id')
                    ->relationship('form', 'title', fn (Builder $query) => $query->where('sae_id', auth()->user()->sae_id))
                    ->label('Filtrer par formulaire'),
                SelectFilter::make('programme')
                    ->label('Filtrer par programme')
                    ->options(fn () => \App\Models\ProgrammeAccompagnement::where('sae_id', auth()->user()->sae_id)->pluck('nom_du_programme', 'id'))
                    ->query(function (Builder $query, array $data) {
                        if ($data['value']) {
                            $query->whereHas('form.programmeAccompagnement', function (Builder $query) use ($data) {
                                $query->where('id', $data['value']);
                            });
                        }
                    }),
                TernaryFilter::make('is_complete')
                    ->label('Statut de complétion'),
            ])
            ->recordActions([
                Action::make('Voir Formulaire')
                    ->label('Formulaire')
                    ->icon('heroicon-o-document-text')
                    ->color('success')
                    ->modalHeading(fn ($record) => "Réponses au formulaire de {$record->entrepreneur->nom}")
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
                    ->slideOver()
                    ->modalWidth(Width::Full)
                    ->schema([
                        ViewEntry::make('form_response_preview')
                            ->view('components.voir_formulaire_rempli', fn ($record) => compact('record')),
                    ])
                    // ->visible(fn ($record): bool => $record->formResponse()->exists())
                    ->button(),
                // ViewAction::make(),
                // EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
