<?php

namespace App\Filament\Coachs\Resources\Projets\Tables;

use App\Helper\CompoenentHelper;
use App\Helper\GlobalFunctions;
use App\Helper\NotificationHelper;
use App\Models\LivrableProjet;
use App\Models\Projet;
use App\Models\TypeLivrableEntrepreneur;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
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
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ProjetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                //
                View::make('filament.resources.projet_table_vue'),
            ])
            ->contentGrid(['xs' => 1, 'md' => 2, 'lg' => 3])->extraAttributes(['class' => 'p-0'])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('jointure')
                    ->label('Joindre un livrable')
                    ->button()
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
                                        ->reactive()
                                        ->options(TypeLivrableEntrepreneur::pluck('libelle', 'id'))
                                        ->belowContent(
                                            fn ($get) => TypeLivrableEntrepreneur::find($get('type_livrable_entrepreneur_id'))?->est_obligatoire ? TextEntry::make('content')->hiddenLabel()->state('**Ce doc est obligatoire**')->color('danger') : ''
                                        )
                                        ->required(fn ($get) => TypeLivrableEntrepreneur::find($get('type_livrable_entrepreneur_id'))?->est_obligatoire),
                                    TextInput::make('lien_drive')
                                        ->nullable(),
                                ]),

                            CompoenentHelper::getFileUploadComponent(
                                fieldName: 'chemin_livrable',
                                directory: fn ($record) => GlobalFunctions::getEntrepreneurLivrablePathSaeAndCoachSide()($record->entrepreneur), disk: 'public')
                                ->live()
                                ->required()
                                ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                                ->columnSpanFull(),
                            // FileUpload::make('chemin_livrable')
                            //     ->label('Livrable')
                            //     ->required()
                            //     ->live()
                            //     ->disk('public')
                            //     ->visibility('public')
                            //     ->preserveFilenames()
                            //     ->moveFiles()
                            //     // ->belowContent(fn($state) => $state ?? "Rechoisir votre fichier")
                            //     ->directory(
                            //         function (?Model $record) {
                            //             // dd($record->entrepreneur);
                            //             if (Filament::getCurrentPanel()->getId() == 'coachs' || Filament::getCurrentPanel()->getId() == 'saes') {
                            //                 $nom_sae = Auth::user()->sae?->nom_sae;

                            //                 return str($nom_sae)->slug().'/'.'Livrable_projet/'.$record->entrepreneur->nom.'_'.$record->entrepreneur->prenom;
                            //             }
                            //         }
                            //     )
                            //     ->columnSpanFull(),
                            // //                TextInput::make('text_du_lien')
                            // //                ->nullable(),
                        ]
                    )->action(function (array $data, Action $action, ?Model $record) {

                        if (isset($data['chemin_livrable'])) {
                            $dernier_element = explode('/', $data['chemin_livrable']);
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

                            NotificationHelper::displayNotification(
                                'Soumission livrable',
                                'Le livrable a été soumis avec succès',
                                Heroicon::CheckCircle,
                                'success'
                            )->iconSize(IconSize::TwoExtraLarge);
                        }

                        if (! isset($data['chemin_livrable'])) {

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
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                //                BulkActionGroup::make([
                //                    DeleteBulkAction::make(),
                //                    ForceDeleteBulkAction::make(),
                //                    RestoreBulkAction::make(),
                //                ]),
            ]);
    }
}
