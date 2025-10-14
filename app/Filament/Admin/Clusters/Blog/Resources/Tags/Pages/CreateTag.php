<?php

namespace App\Filament\Admin\Clusters\Blog\Resources\Tags\Pages;

use App\Filament\Admin\Clusters\Blog\Resources\Tags\TagResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTag extends CreateRecord
{
    protected static string $resource = TagResource::class;
}
