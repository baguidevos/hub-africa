<?php

namespace App\Filament\Admin\Clusters\Evenement\Resources\Participants;

use App\Filament\Admin\Clusters\Evenement\EvenementCluster;
use App\Filament\Admin\Clusters\Evenement\Resources\Participants\Pages\ListParticipants;
use App\Filament\Admin\Clusters\Evenement\Resources\Participants\Schemas\ParticipantForm;
use App\Filament\Admin\Clusters\Evenement\Resources\Participants\Schemas\ParticipantInfolist;
use App\Filament\Admin\Clusters\Evenement\Resources\Participants\Tables\ParticipantsTable;
use App\Models\Participant;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class ParticipantResource extends Resource
{
    use AccessResourceTrait;
    protected static ?string $model = Participant::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DeviceTablet;

    protected static ?string $recordTitleAttribute = 'nom';

    protected static ?string $cluster = EvenementCluster::class;


    public static function form(Schema $schema): Schema
    {
        return ParticipantForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ParticipantInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ParticipantsTable::configure($table);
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
            'index' => ListParticipants::route('/'),
            // 'create' => CreateParticipant::route('/create'),
            // 'view' => ViewParticipant::route('/{record}'),
            // 'edit' => EditParticipant::route('/{record}/edit'),
        ];
    }

}
