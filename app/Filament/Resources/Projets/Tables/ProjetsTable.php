<?php

namespace App\Filament\Resources\Projets\Tables;

use App\Enums\TypeUserEnum;
use App\Filament\Resources\ProgrammeAccompagnementResource\RelationManagers\ProjetsRelationManager;
use App\Models\Sae;
use App\Models\TypeUser;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ProjetsTable
{

    public static function configure(Table $table): Table
    {

        return $table
            ->columns([

                View::make('filament.resources.projet_table_vue'),

                //    Stack::make([
                //
                //                TextColumn::make('entrepreneur.email')
                //                    ->searchable()
                //                    ->sortable(),
                //
                //                ImageColumn::make('logo'),
                //
                //                ImageColumn::make('affiche')->columnSpanFull(),
                //    TextColumn::make('odd'),
                //    TextColumn::make('etape_actuelle')->label('sfg'),
                //                IconColumn::make('a_leve_des_fonds')
                //                ->boolean(),
                //
                //    TextColumn::make('montant_levee_fonds'),
                //
                //    TextColumn::make('montant_investi'),
                //
                //                ProjetsRelationManager::getTextColumnTableComponent('problematique'),
                //    ])
                //                ProjetsRelationManager::getTextColumnTableComponent('presentation_produit_service'),
                //                ProjetsRelationManager::getTextColumnTableComponent('segments_clients'),
                //                ProjetsRelationManager::getTextColumnTableComponent('proposition_valeur'),
                //                ProjetsRelationManager::getTextColumnTableComponent('domaine_projet'),
                //                ProjetsRelationManager::getTextColumnTableComponent('resume_projet'),
                //                ProjetsRelationManager::getTextColumnTableComponent('pitch_projet'),
                //                ProjetsRelationManager::getTextColumnTableComponent('prochaines_etapes'),
                //                ProjetsRelationManager::getTextColumnTableComponent('ce_que_vous_avez_realise'),
                //                ProjetsRelationManager::getTextColumnTableComponent('blocages'),


            ])->contentGrid(['xs' => 1, 'md' => 2, 'lg' => 3,])->extraAttributes(['class' => 'p-0'])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                AttachAction::make('Coach')
                    ->label('Attribuer un coach')
                    ->preloadRecordSelect()
                    ->schema([
                        Select::make('coach_id')
                            ->label("Nom du coach")
                            ->relationship('users', 'name')
//                        ->options(User::whereTypeUserId(TypeUser::whereLibelle(TypeUserEnum::Coach)->first()->id)->pluck('name', 'id'))
//                        ->options(Auth::user()->sae->coachs->pluck('name','id'))
                    ])
                    ->attachAnother(false)
                    ->modalHeading("Attribution d'un coach au projet")
                    ->action(function ($data, $record) {
                        $coach = User::find($data['coach_id']);

                        Notification::make('evnoi_coach_attibution')
                            ->title('Attibution de projet')
                            ->body("Un projet vient de vous être attribué")
                            ->actions([
                                Action::make('consulter')
                                ->label('Consulter')
                                ->action(fn()=>ds())
                                ->button()
                            ])->sendToDatabase($coach);

                    })
                    ->button()
                    ->color('info')
                    ->size('lg')
                    ->modalSubmitActionLabel('Attribuer'),
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                    ViewAction::make(),
                    RestoreAction::make(),
                    ForceDeleteAction::make(),
                ])
                    ->label('Actions')
                    ->button()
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
