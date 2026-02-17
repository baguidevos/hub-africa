<?php

namespace App\Filament\Sae\Resources\DemandeAccompagnements\Tables;

use App\Enums\StatutAccompagnementActifEnum;
use App\Enums\StatutDemandeEnum;
use App\Filament\Entrepreneur\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use App\Helper\CompoenentHelper;
use App\Models\DemandeAccompagnement;
use App\Models\Entrepreneur;
use App\Models\ProgrammeAccompagnement;
use App\Models\Sae;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Notifications\Notification;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\DemandeAccompagnementVerdict;
use Illuminate\Support\HtmlString;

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
                    ->disabled(fn($record) => $record->statut_demande !== StatutDemandeEnum::En_Attente->value)
                    ->color(fn($record) => $record->statut_demande !== StatutDemandeEnum::En_Attente->value ? 'gray' : 'info')
                    ->action(function (DemandeAccompagnement $record, $data) {
                        DB::transaction(function () use ($record, $data) {
                            /**
                             * @var Sae $sae
                             */
                            $sae = Auth::user()->sae;

                            /**
                             * @var Entrepreneur $entrepreneur
                             */
                            $entrepreneur = $record->entrepreneur->load('projet');

                            /**
                             * @var ProgrammeAccompagnement $programme
                             */
                            $programme = $record->programmeAccompagnement;

                            // dd($entrepreneur, $data, $record);
            
                            if (!$entrepreneur->projet) {
                                Notification::make('Pas de projet')
                                    ->title('Projet inexistant')
                                    ->body("Cet entrepreneur n'a aucun projet soumis !")
                                    ->color('danger')
                                    ->icon(Heroicon::ExclamationTriangle)
                                    ->iconColor('danger')
                                    ->send();
                            } else {

                                // Maj du statut de demande
                                $record->update([
                                    'statut_demande' => $data['statut_demande'],
                                ]);

                                // Création d'une notation
                                $record->notation()->create([
                                    'score' => $data['score'],
                                    'observations' => $data['observations'],
                                    'actions_correctives' => $data['actions_correctives'],
                                    'feedback' => $data['feedback']
                                ]);

                                if ($record->statut_demande == StatutDemandeEnum::Accepte) {

                                    // Ajoût dans le programme
                                    $programme->projets()->attach($entrepreneur->projet);

                                    // Ajoût de l'entrepreneur aux entrepreneur accompagné par la SAE
                                    $sae->entrepreneurs()->attach($record->entrepreneur_id);

                                    // Ajoût du projet aux projets accompagnés par la SAE
                                    $sae->projets()->attach($entrepreneur->projet);

                                    // Accompagnement actifs
                                    $entrepreneur->accompagnementsActifs()->create(
                                        [
                                            'sae_id' => $sae->id,
                                            'programme_accompagnement_id' => $programme->id,
                                            'date_debut' => $programme->date_debut,
                                            'date_fin_prevue' => $programme->date_fin,
                                            'statut' => StatutAccompagnementActifEnum::En_Cours->value,
                                        ]
                                    );

                                    Notification::make("{$record->id}")
                                        ->title('Demande Accepté')
                                        ->body('Invitation a rejoindre la cohorte')
                                        ->actions([
                                            Action::make('consulter_feedback')
                                                ->label('Feddback')
                                                ->url(fn() => DemandeAccompagnementResource::getUrl('view', ['record' => $record], panel: Filament::getPanel('entrepreneur')->getId())),
                                        ])
                                        ->sendToDatabase($entrepreneur);

                                    Notification::make('demande_acceptee')
                                        ->title('Demande Accepté')
                                        ->body("Vous avez accepté d'accompagner le projet {$entrepreneur->projet->nom_du_projet}")
                                        ->send();
                                }

                                // Envoi de l'email de verdict (acceptation ou refus)
                                if ($entrepreneur->email) {
                                    Mail::to($entrepreneur->email)->send(new DemandeAccompagnementVerdict($record));
                                }

                            }
                        });

                    })->schema([
                            // Grid::make()
                            // ->schema([
                            Select::make('statut_demande')
                                ->label('Statut de la demande')
                                ->required()
                                ->default(StatutDemandeEnum::En_Attente)
                                ->options(StatutDemandeEnum::class),
                            TextInput::make('score')
                                ->numeric()
                                ->maxValue(20)
                                ->minValue(2)
                                ->required()
                                ->label('Donnez une note au projet'),
                            // ]),
                            Textarea::make('observations')
                                ->belowContent(TextEntry::make('observations')->state('**Vos Observations sur le projet**')->color(Color::Red)->hiddenLabel()->formatStateUsing(fn(string $state): HtmlString => new HtmlString($state)))
                                ->columnSpanFull(),

                            RichEditor::make('actions_correctives')
                                ->belowContent(TextEntry::make('actions_correctives')->state("**Ce qu'il faut revoir**")->color(Color::Red)->hiddenLabel()->formatStateUsing(fn(string $state): HtmlString => new HtmlString($state)))
                                ->label('Ce qu\'il faut améliorer')
                                ->required(),

                            RichEditor::make('feedback')
                                ->belowContent(TextEntry::make('feedback')->state("**Ce feedback sera envoyé à l'entrepreneur!**")->color(Color::Red)->hiddenLabel()->formatStateUsing(fn(string $state): HtmlString => new HtmlString($state)))
                                ->label('Donnez votre feedback')
                                ->required(),
                        ]),
                Action::make('Voir Formulaire')
                    ->label('Formulaire')
                    ->icon('heroicon-o-document-text')
                    ->color('success')
                    ->modalHeading(fn(DemandeAccompagnement $record) => "Réponses au formulaire de {$record->entrepreneur->nom}")
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
                    ->slideOver()
                    ->modalWidth(Width::Full)
                    ->schema([
                        ViewEntry::make('form_response_preview')
                            ->view('components.voir_formulaire_rempli', fn($record) => compact('record')),
                    ])
                    ->visible(fn(DemandeAccompagnement $record): bool => $record->formResponse()->exists())
                    ->button(),
                Action::make('Lire la demande')
                    ->label('Demande')
                    ->modalHeading(fn($record) => "Demande d'accompagnement de {$record->entrepreneur->nom}")
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
                    ->slideOver()
                    ->modalWidth(Width::Full)
                    ->schema(
                        [
                            //                            Action::make('voir projet')->url(fn ($record) => ProjetResource::getUrl('view', ['record' => $record->entrepreneur->projet], panel: filament()->getPanel(PanelEnum::SAE->value)->getId())),
                            ViewEntry::make('demande_slider')
                                ->view('components.lire_demande_vue', fn($record) => compact('record')),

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
