<?php

namespace App\Filament\Sae\Resources\Users;

use App\Filament\Sae\Resources\Users\Pages\CreateUser;
use App\Filament\Sae\Resources\Users\Pages\EditUser;
use App\Filament\Sae\Resources\Users\Pages\ListUsers;
use App\Filament\Sae\Resources\Users\Pages\ViewUser;
use App\Filament\Sae\Resources\Users\Schemas\UserForm;
use App\Filament\Sae\Resources\Users\Schemas\UserInfolist;
use App\Filament\Sae\Resources\Users\Tables\UsersTable;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\User;
use App\Services\AuthServices;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class UserResource extends Resource
{

    use AccessResourceTrait;
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string | UnitEnum | null $navigationGroup = 'Structure';

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UserInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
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
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'view' => ViewUser::route('/{record}'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereBelongsTo(AuthServices::AuthUserSae(),'sae');
    }
}
