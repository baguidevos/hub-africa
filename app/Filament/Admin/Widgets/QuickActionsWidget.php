<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\Widget;

class QuickActionsWidget extends Widget
{
    protected string $view = 'filament.admin.widgets.quick-actions-widget';
   protected static ?int $sort = 1;

    protected int | string | array $columnSpan = [
        'sm' => 1,
        'md' => 2,
        'lg' => 3,
    ];
}
