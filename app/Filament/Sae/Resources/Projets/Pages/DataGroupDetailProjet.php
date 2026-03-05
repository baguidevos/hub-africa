<?php

namespace App\Filament\Sae\Resources\Projets\Pages;

use App\Filament\Coachs\Resources\Projets\ProjetResource;
use App\Models\LivrableProjet;
use App\Models\Projet;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconSize;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class DataGroupDetailProjet extends \Filament\Resources\Pages\Page implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithSchemas;
    use InteractsWithTable;

    protected static string $resource = ProjetResource::class;

    public Projet $projet;

    protected string $view = 'livewire.projet.datagroupdetailprojet';

    public function mount(Projet $record): void
    {
        $this->projet = $record;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('passerAuNiveauSuivant')
                ->label('Passer au niveau suivant')
                ->color('success')
                ->icon(Heroicon::ArrowTrendingUp)
                ->disabled(fn() => !$this->projet->canMoveToNextLevel(auth()->user()->sae_id))
                ->requiresConfirmation()
                ->modalHeading('Passage au niveau supérieur')
                ->modalDescription(fn() => new \Illuminate\Support\HtmlString(
                    "Êtes-vous sûr de vouloir faire passer ce projet du niveau <strong>" .
                    ($this->projet->etape_actuelle->name ?? $this->projet->niveau_accompagnement->name ?? 'Actuel') .
                    "</strong> au niveau <strong>" .
                    $this->projet->getNextLevel()?->name .
                    "</strong> ?"
                ))
                ->action(function () {
                    $nextLevel = $this->projet->getNextLevel();
                    if ($nextLevel) {
                        $this->projet->update([
                            'niveau_accompagnement' => $nextLevel,
                            'etape_actuelle' => $nextLevel,
                        ]);

                        Notification::make()
                            ->title('Niveau mis à jour')
                            ->body("Le projet est passé au niveau : " . $nextLevel->name)
                            ->success()
                            ->send();
                    }
                }),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => $this->projet->livrables()->getQuery())
            ->columns([
                Stack::make([
                    ImageColumn::make('image')
                        ->getStateUsing(
                            function ($record): string {
                                $fileExtension = pathinfo(storage_path($record->chemin_livrable), PATHINFO_EXTENSION);

                                if ($fileExtension == 'docx') {
                                    return asset('images/icon/doc.png');
                                }
                                if ($fileExtension == 'pdf') {
                                    return asset('images/icon/pdf1.png');
                                }
                                if ($fileExtension == 'xls') {
                                    return asset('images/icon/xls.png');
                                }

                                return asset('images/icon/default.png');
                            }
                        )->alignCenter()->imageSize(100),
                    TextColumn::make('titre_livrable')
                        ->weight(FontWeight::ExtraBold)
                        ->alignCenter(),
                    TextColumn::make('statut')
                        ->badge()
                        ->alignCenter(),
                    TextColumn::make('note')
                        ->formatStateUsing(fn($record) => $record->note !== null ? $record->note . '/' . ($record->typeProjet?->note_max ?? 20) : '-')
                        ->alignCenter(),
                ])
                    ->alignCenter()
                    ->alignment(Alignment::Center),
                //                ->extraAttributes(['class' => "items-center-safe justify-center text-center"])
            ])
            ->contentGrid([
                'md' => 4,
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActionsAlignment('center')
            ->recordActions([
                //
                Action::make('telecharger_livrable')
                    ->label('Télécharger')
                    ->button()
                    ->hiddenLabel()
                    ->icon(Heroicon::ArrowDownTray)
                    ->extraAttributes(['download' => true, 'wire:navigate' => false])
                    ->action(fn($record) => Storage::download($record->chemin_livrable))
                // ->url(fn ($record) => asset('storage/' . $record->chemin_livrable))
                ,
                //                Action::make('telecharger_livrable')
                //                    ->label('Voir')
                //                    ->link()
                //                    ->url(fn($record) => Storage::temporaryUrl($record->chemin_livrable, 3600)),
                DeleteAction::make()
                    ->hiddenLabel()
                    ->button()
                    ->action(function (LivrableProjet $record) {
                        Storage::disk('public')->delete($record->chemin_livrable);

                        $record->delete();

                        Notification::make('sup_livrable')
                            ->title('Suppression du livrable')
                            ->body('Livrable supprimé avec succès')
                            ->icon(Heroicon::CheckCircle)
                            ->iconColor('success')
                            ->iconSize(IconSize::TwoExtraLarge)
                            ->send();
                    }),
                Action::make('evaluer')
                    ->label('Évaluer')
                    ->button()
                    ->color('warning')
                    ->icon(Heroicon::Pencil)
                    ->fillForm(fn(LivrableProjet $record) => [
                        'statut' => $record->statut,
                        'note' => $record->note,
                        'commentaire_evaluation' => $record->commentaire_evaluation,
                    ])
                    ->form(fn(LivrableProjet $record) => [
                        \Filament\Forms\Components\Select::make('statut')
                            ->options(\App\Enums\StatutLivrableEnum::class)
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('note')
                            ->numeric()
                            ->maxValue($record->typeProjet?->note_max ?? 20)
                            ->minValue(0)
                            ->suffix('/' . ($record->typeProjet?->note_max ?? 20))
                            ->helperText('Note min. pour validation : ' . ($record->typeProjet?->note_min_validation ?? 10)),
                        \Filament\Forms\Components\Textarea::make('commentaire_evaluation')
                            ->label('Commentaire')
                            ->rows(3),
                    ])
                    ->action(function (LivrableProjet $record, array $data) {
                        $record->update($data);

                        Notification::make()
                            ->title('Évaluation enregistrée')
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
