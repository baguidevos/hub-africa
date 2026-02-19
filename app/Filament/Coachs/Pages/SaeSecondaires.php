<?php

namespace App\Filament\Coachs\Pages;

use Filament\Pages\Page;
use App\Filament\Coachs\Widgets\MySecondarySaesTableWidget;
use App\Filament\Coachs\Widgets\AvailableSaesTableWidget;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class SaeSecondaires extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::BuildingOffice2;


    protected string $view = 'filament.coachs.pages.sae-secondaires';

    protected static ?string $title = 'SAEs Secondaires';

    protected static ?string $navigationLabel = 'SAEs Secondaires';

    protected static ?string $slug = 'saes-secondaires';

    protected static string | UnitEnum | null $navigationGroup = 'Mon Espace';


    public function getHeaderWidgets(): array
    {
        return [
            // MySecondarySaesTableWidget::class,
            // AvailableSaesTableWidget::class,
        ];
    }

    public function getFooterWidgets(): array
    {
        return [];
    }

    public function getColumns(): array
    {
        return [
            'default' => 1,
        ];
    }
}
