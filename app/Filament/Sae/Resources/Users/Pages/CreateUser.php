<?php

namespace App\Filament\Sae\Resources\Users\Pages;

use App\Filament\Sae\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
