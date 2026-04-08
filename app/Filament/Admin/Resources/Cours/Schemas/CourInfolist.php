<?php

namespace App\Filament\Admin\Resources\Cours\Schemas;

use Filament\Schemas\Schema;

class CourInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \App\Filament\Sae\Resources\CoursResource\Schemas\CourInfolist::getInfolistSchema(),
            ]);
    }
}
