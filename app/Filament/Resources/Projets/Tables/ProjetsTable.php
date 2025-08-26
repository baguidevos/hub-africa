<?php

namespace App\Filament\Resources\Projets\Tables;

use App\Filament\Resources\ProgrammeAccompagnementResource\RelationManagers\ProjetsRelationManager;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ProjetsTable
{

    public static function configure(Table $table) : Table
    {
        return  $table
            ->columns([

                View::make('filament.resources.projet_table_vue'),

//                Stack::make([
//
//                TextColumn::make('entrepreneur.email')
//                    ->searchable()
//                    ->sortable(),
//
//                ImageColumn::make('logo'),
//
//                ImageColumn::make('affiche')->columnSpanFull(),
//                TextColumn::make('odd'),
//                TextColumn::make('etape_actuelle')->label('sfg'),
//                IconColumn::make('a_leve_des_fonds')
//                ->boolean(),
//
//                TextColumn::make('montant_levee_fonds'),
//
//                TextColumn::make('montant_investi'),
//
//                ProjetsRelationManager::getTextColumnTableComponent('problematique'),
//                ])
//                ProjetsRelationManager::getTextColumnTableComponent('presentation_produit_service'),
//                ProjetsRelationManager::getTextColumnTableComponent('segments_clients'),
//                ProjetsRelationManager::getTextColumnTableComponent('proposition_valeur'),
//                ProjetsRelationManager::getTextColumnTableComponent('domaine_projet'),
//                ProjetsRelationManager::getTextColumnTableComponent('resume_projet'),
//                ProjetsRelationManager::getTextColumnTableComponent('pitch_projet'),
//                ProjetsRelationManager::getTextColumnTableComponent('prochaines_etapes'),
//                ProjetsRelationManager::getTextColumnTableComponent('ce_que_vous_avez_realise'),
//                ProjetsRelationManager::getTextColumnTableComponent('blocages'),


            ])->contentGrid(['xs'=> 1, 'md'=> 2, 'lg'=> 3,])->extraAttributes(['class'=> 'p-0'])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                ViewAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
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
