<?php

namespace App\Helper\Resources\User;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserComponents
{

    public static function getCompteComponents(Schema $schema): Schema
    {
        return $schema
            ->components([

            ]);
    }


    public static function getMoreInformationsComponents(Schema $schema) : Schema
    {
        return $schema
            ->components([

            ]);
    }
}
