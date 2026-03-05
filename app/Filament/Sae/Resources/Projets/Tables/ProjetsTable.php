<?php

namespace App\Filament\Sae\Resources\Projets\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportHeaderAction;
use App\Filament\Coachs\Resources\Projets\ProjetResource;
use App\Filament\Resources\ProgrammeAccompagnementResource\RelationManagers\ProjetsRelationManager;
use App\Filament\Sae\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use App\Helper\NotificationHelper;
use App\Models\Projet;
use App\Models\TypeLivrableEntrepreneur;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\AttachAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Html;
use Filament\Support\Enums\IconSize;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProjectAssignedToCoach;
use App\Mail\CoachAssignedToEntrepreneur;
use App\Enums\TypeUserEnum;
use App\Models\TypeUser;
use App\Services\AuthServices;

class ProjetsTable
{
    public static function configure(Table $table): Table
    {

        return $table
            ->columns([

                View::make('filament.resources.projet_table_vue'),
                //                ProjetsRelationManager::getTextColumnTableComponent('blocages'),

            ])->contentGrid(['xs' => 1, 'md' => 2, 'lg' => 3])->extraAttributes(['class' => 'p-0'])
            ->filters([
                SelectFilter::make('programme_accompagnements')
                    ->relationship('programmeAccompagnements', 'nom_du_programme', fn(Builder $query) => $query->where('sae_id', Auth::user()->sae_id))
                    ->label('Filtrer par programme'),
                SelectFilter::make('domaine_projet')
                    ->options(\App\Enums\DomaineProjetEnum::class)
                    ->label('Domaine'),
                SelectFilter::make('etape_actuelle')
                    ->options(\App\Enums\NiveauAccompagnementEnum::class)
                    ->label('Étape actuelle'),
                TernaryFilter::make('a_leve_des_fonds')
                    ->label('Levée de fonds'),
                // TrashedFilter::make(),
            ])
            ->emptyStateHeading('Aucun projet accepté')
            ->emptyStateDescription('Veuillez accepter un projet !')
            ->emptyStateActions([
                Action::make('acceptation')
                    ->label('Voir les demandes')
                    ->url(fn() => DemandeAccompagnementResource::getUrl()),
            ])
            ->emptyStateDescription('Veuillez accepter un projet pour le voir apparaître ici !')
            ->recordActionsAlignment('center')
            ->recordActions([
                ActionGroup::make([
                    AttachAction::make('Coach')
                        ->label('Attribuer un coach')
                        ->preloadRecordSelect()
                        ->schema([
                            Select::make('coach_id')
                                ->label('Nom du coach')
                                ->searchable()
                                ->preload()
                                ->options(function () {
                                    $sae = AuthServices::AuthUserSae();
                                    $coachTypeId = TypeUser::whereLibelle(TypeUserEnum::Coach->value)->first()?->id;

                                    $coaches = User::query()
                                        ->where('type_user_id', $coachTypeId)
                                        ->where(
                                            fn(Builder $query) => $query
                                                ->where('sae_id', $sae->id)
                                                ->orWhereHas('saesSecondaires', fn(Builder $q) => $q->where('sae_id', $sae->id))
                                        )
                                        ->get();

                                    $principals = $coaches->where('sae_id', $sae->id)
                                        ->mapWithKeys(fn(User $user) => [$user->id => $user->name]);

                                    $secondaries = $coaches->where('sae_id', '!=', $sae->id)
                                        ->mapWithKeys(fn(User $user) => [$user->id => $user->name]);

                                    return [
                                        'Coachs Principaux' => $principals->toArray(),
                                        'Coachs Secondaires' => $secondaries->toArray(),
                                    ];
                                }),
                        ])
                        ->disabled(fn(Projet $record) => $record->users()->exists())
                        ->attachAnother(false)
                        // ->disabled(fn($record)=> )
                        ->modalHeading("Attribution d'un coach au projet")
                        ->action(function ($data, $record) {
                            $coachId = $data['coach_id'];
                            $record->users()->attach($coachId);

                            $coach = User::find($coachId);

                            Notification::make('evnoi_coach_attibution')
                                ->title('Attibution de projet')
                                ->body('Un projet vient de vous être attribué')
                                ->actions([
                                    Action::make("consulter{$record->id}")
                                        ->label('Consulter')
                                        ->url(ProjetResource::getUrl('view', ['record' => $record], panel: filament()->getPanel('coachs')->getId())),
                                ])->sendToDatabase($coach);

                            // Envoi d'un email au coach si présent
                            if ($coach->email) {
                                Mail::to($coach->email)->send(new ProjectAssignedToCoach($record, $coach));
                            }

                            // Envoi d'un email à l'entrepreneur si présent
                            if ($record->entrepreneur?->email) {
                                Mail::to($record->entrepreneur->email)->send(new CoachAssignedToEntrepreneur($record, $coach));
                            }

                        })
                        // ->button()
                        ->icon(Heroicon::Newspaper)
                        ->color('info')
                        ->size('lg')
                        ->modalSubmitActionLabel('Attribuer'),
                    Action::make('detach_coach')
                        ->label('Désassigner le coach')
                        ->icon(Heroicon::UserMinus)
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Retirer le coach du projet ?')
                        ->modalDescription('Êtes-vous sûr de vouloir retirer le coach assigné à ce projet ?')
                        ->modalSubmitActionLabel('Retirer')
                        ->visible(fn(Projet $record) => $record->users()->exists())
                        ->action(function (Projet $record) {
                            $record->users()->detach();

                            Notification::make()
                                ->title('Coach retiré avec succès')
                                ->success()
                                ->send();
                        }),
                    Action::make('jointure')
                        ->icon(Heroicon::Link)
                        ->label('Joindre un livrable')
                        // ->button()
                        ->color('warning')
                        ->schema(
                            [
                                Grid::make(3)
                                    ->columnSpanFull()
                                    ->components([
                                        TextInput::make('titre_livrable')
                                            ->label('Nom du livrable')
                                            ->required(),
                                        Select::make('type_livrable_entrepreneur_id')
                                            ->label('Type Livrable')
                                            ->searchable()
                                            ->hiddenLabel()
                                            ->aboveContent('Veuillez choisir le type')
                                            ->reactive()
                                            ->options(TypeLivrableEntrepreneur::pluck('libelle', 'id'))
                                            ->belowContent(
                                                fn($get) => TypeLivrableEntrepreneur::find($get('type_livrable_entrepreneur_id'))?->est_obligatoire ? TextEntry::make('content')->hiddenLabel()->state('**Ce doc est obligatoire**')->color('danger') : ''
                                            )
                                            ->required(fn($get) => TypeLivrableEntrepreneur::find($get('type_livrable_entrepreneur_id'))?->est_obligatoire),
                                        TextInput::make('lien_drive')
                                            ->nullable(),
                                    ]),
                                FileUpload::make('chemin_livrable')
                                    ->label('Livrable')
                                    ->required()
                                    ->live()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->preserveFilenames()
                                    ->moveFiles()
                                    // ->belowContent(fn($state) => $state ?? "Rechoisir votre fichier")
                                    ->directory(
                                        function (?Model $record) {
                                            // dd($record->entrepreneur);
                                            if (Filament::getCurrentPanel()->getId() == 'coachs' || Filament::getCurrentPanel()->getId() == 'saes') {
                                                $nom_sae = Auth::user()->sae?->nom_sae;

                                                return str($nom_sae)->slug() . '/' . 'Livrable_projet/' . str($record->entrepreneur->nom)->slug(separator: '_') . '_' . str($record->entrepreneur->prenom)->slug(separator: '_');
                                            }
                                        }
                                    )
                                    ->columnSpanFull(),
                                //                TextInput::make('text_du_lien')
                                //                ->nullable(),
                            ]
                        )->action(function (array $data, Action $action, ?Model $record) {

                            if (isset($data['chemin_livrable'])) {
                                $dernier_element = explode('/', $data['chemin_livrable']);

                                // $livrable = LivrableProjet::create([
                                //     'chemin_livrable' => $data['chemin_livrable'],
                                //     'lien_drive' => $data['chemin_livrable'],
                                //     'type_livrable_entrepreneur_id' => $data['chemin_livrable'],
                                //     'titre_livrable' => end($dernier_element)
                                // ]);
                
                                /**
                                 * @var Projet
                                 */
                                $record->livrables()->create([
                                    'titre_livrable' => $data['titre_livrable'],
                                    'chemin_livrable' => $data['chemin_livrable'],
                                    'lien_drive' => $data['lien_drive'],
                                    'type_livrable_entrepreneur_id' => $data['type_livrable_entrepreneur_id'],
                                    'text_du_lien' => end($dernier_element),
                                ]);
                                // dd($data, $record, );
                
                                NotificationHelper::displayNotification(
                                    'Soumission livrable',
                                    'Le livrable a été soumis avec succès',
                                    Heroicon::CheckCircle,
                                    'success'
                                )->iconSize(IconSize::TwoExtraLarge);
                            }

                            if (!isset($data['chemin_livrable'])) {

                                // le content du modal lors de l'erreur (bug)
                                $action->modalContent(Html::make('Erreur'));

                                // Notif pour erreur
                                Notification::make('erreur_fichier_manquant')
                                    ->title('Fichier manquant')
                                    ->body('Votre fichier manque, rechoisir le fichier')
                                    ->icon(Heroicon::ExclamationTriangle)
                                    ->iconColor('danger')
                                    ->iconSize(IconSize::ExtraLarge)
                                    ->color('danger')
                                    ->send();

                                // Arrêt sans fermer le modal
                                throw new Halt;
                            }

                        }),
                ])
                    ->label('Actions sur le projet')
                    ->button()
                    ->icon(Heroicon::MagnifyingGlass)
                    ->dropdownPlacement(placement: 'right'),
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                    ViewAction::make(),
                    RestoreAction::make(),
                    ForceDeleteAction::make(),
                ])
                    ->color('danger')
                    ->dropdownPlacement('right')
                    ->badge()
                    ->label('Actions')
                    ->button(),
            ])
            ->headerActions([
                FilamentExportHeaderAction::make('exporter')
                    ->outlined()
                    ->disabled()
                    ->label('Exporter les projets')
                    ->icon(Heroicon::ArrowDownTray)
                    ->color('success')
                    ->size('lg'),
            ])
            ->toolbarActions([
                //                BulkActionGroup::make([
                //                    DeleteBulkAction::make(),
                //                    RestoreBulkAction::make(),
                //                    ForceDeleteBulkAction::make(),
                //                ]),
            ]);
    }
}
