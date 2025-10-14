<?php

namespace App\Filament\Admin\Clusters\Evenement\Resources\Activites;

use App\Filament\Admin\Clusters\Evenement\EvenementCluster;
use App\Filament\Admin\Clusters\Evenement\Resources\Activites\Pages\ListActivites;
use App\Filament\Admin\Clusters\Evenement\Resources\Activites\Schemas\ActiviteForm;
use App\Filament\Admin\Clusters\Evenement\Resources\Activites\Schemas\ActiviteInfolist;
use App\Filament\Admin\Clusters\Evenement\Resources\Activites\Tables\ActivitesTable;
use App\Models\Activite;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class ActiviteResource extends Resource
{
    use AccessResourceTrait;
    protected static ?string $model = Activite::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Briefcase;

    protected static ?string $recordTitleAttribute = 'titre';

    protected static ?string $cluster = EvenementCluster::class;


    public static function form(Schema $schema): Schema
    {
        return ActiviteForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ActiviteInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ActivitesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivites::route('/'),
            // 'create' => CreateActivite::route('/create'),
            // 'view' => ViewActivite::route('/{record}'),
            // 'edit' => EditActivite::route('/{record}/edit'),
        ];
    }


}
