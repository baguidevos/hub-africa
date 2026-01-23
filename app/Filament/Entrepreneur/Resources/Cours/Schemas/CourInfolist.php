<?php

namespace App\Filament\Entrepreneur\Resources\Cours\Schemas;

use Filament\Schemas\Schema;

class CourInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return \App\Filament\Sae\Resources\CoursResource\Schemas\CourInfolist::configure($schema);
    }
}
