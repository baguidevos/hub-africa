<?php
namespace App\Filament\Admin\Clusters\Accompagnement\Widgets\Accompagnement;



use Filament\Widgets\Widget;

class AccompagnementQuickActionsWidget extends Widget
{
    protected string $view = 'filament.admin.widgets.accompagnement.accompagnement-quick-actions-widget';

    protected int | string | array $columnSpan = 'full';
}
