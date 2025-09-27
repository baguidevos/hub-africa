<?php

namespace App\Filament\Resources\DemandeAccompagnements\Tables;

use App\Enums\PanelEnum;
use App\Enums\StatutDemandeEnum;
use App\Filament\Entrepreneur\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use App\Filament\Resources\Projets\ProjetResource;
use App\Filament\Resources\Projets\Schemas\ProjetInfolist;
use App\Helper\CompoenentHelper;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class DemandeAccompagnementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('entrepreneur.nom')
                    ->sortable(),
                TextColumn::make('programmeAccompagnement.nom_du_programme')
                    ->sortable(),
                CompoenentHelper::htmlTableColumn('commentaire')
                    ->label('Demande'),
                TextColumn::make('statut_demande')->badge(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->headerActions([
            ])
            ->recordActions([
                //                ViewAction::make(),
                Action::make('Accepter')
                    ->button()
                    ->label('Refuser / Accepter')
                    ->disabled(fn ($record) => $record->statut_demande != StatutDemandeEnum::En_Attente)
                    ->color(fn ($record) => $record->statut_demande != StatutDemandeEnum::En_Attente ? 'gray' : 'info')
                    ->action(function ($record, $data) {
                        // dd($record->entrepreneur->projet);
                        if (! $record->entrepreneur->projet) {
                            Notification::make('Pas de projet')
                                ->title('Projet inexistant')
                                ->body("Cet entrepreneur n'a aucun projet soumis !")
                                ->color('danger')
                                ->icon(Heroicon::ExclamationTriangle)
                                ->iconColor('danger')
                                ->send();
                        } else {

                            $record->update([
                                'statut_demande' => $data['statut_demande'],
                                'feedback' => $data['feedback'],
                            ]);

                            if ($record->statut_demande == StatutDemandeEnum::Accepte) {

                                // Ajoût dans le programme
                                $record->programmeAccompagnement()->associate($record->entrepreneur->projet);
                                // Ajoût de l'entrepreneur aux entrepreneur accompagné par la SAE
                                Auth::user()->sae->entrepreneurs()->attach($record->entrepreneur_id);
                                // Ajoût du projet aux projets accompagnés par la SAE
                                Auth::user()->sae->projets()->attach($record->entrepreneur->projet);
                                // dd($record->entrepreneur_id);

                                Notification::make("{$record->id}")
                                    ->title('Demande Accepté')
                                    ->body('Invitation a rejoindre la cohorte')
                                    ->actions([
                                        Action::make('consulter_feedback')
                                            ->label('Feddback')
                                            ->url(fn () => DemandeAccompagnementResource::getUrl('view', ['record' => $record], panel: Filament::getPanel('entrepreneur')->getId())),
                                    ])
                                    ->sendToDatabase($record->entrepreneur);

                                Notification::make('demande_acceptee')
                                    ->title('Demande Accepté')
                                    ->body("Vous avez accepté d'accompagner le projet {$record->entrepreneur->projet->nom_du_projet}")
                                    ->send();
                            }

                        }
                    })->schema([
                        Select::make('statut_demande')
                            ->label('Statut de la demande')
                            ->required()
                            ->default(StatutDemandeEnum::En_Attente)
                            ->options(StatutDemandeEnum::class),
                        MarkdownEditor::make('feedback')
                            ->belowContent(TextEntry::make('feedback')->state("**Ce feedback sera envoyé à l'entrepreneur!**")->color(Color::Red)->hiddenLabel()->markdown())
                            ->label('Donnez la raison de votre décision')
                            ->required(),
                    ]),
                Action::make('Lire la demande')
                    ->label('Demande')
                    ->modalHeading(fn ($record) => "Demande d'accompagnement de {$record->entrepreneur->nom}")
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
                    ->slideOver()
                    ->modalWidth(Width::Full)
                    ->schema(
                        [
//                            Action::make('voir projet')->url(fn ($record) => ProjetResource::getUrl('view', ['record' => $record->entrepreneur->projet], panel: filament()->getPanel(PanelEnum::SAE->value)->getId())),
                            ViewEntry::make('demande_slider')
                                ->view('components.lire_demande_vue', fn ($record) => compact('record')),

                        ]
                    )->button(),
                //                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
