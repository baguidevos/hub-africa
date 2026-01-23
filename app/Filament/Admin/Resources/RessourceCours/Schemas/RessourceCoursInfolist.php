<?php

namespace App\Filament\Admin\Resources\RessourceCours\Schemas;

use App\Filament\Sae\Resources\RessourceCourResource\Schemas\RessourceCourInfolist;
use Filament\Schemas\Schema;

class RessourceCoursInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(
                RessourceCourInfolist::getResourceCourInfolist()
            );
    }
}
