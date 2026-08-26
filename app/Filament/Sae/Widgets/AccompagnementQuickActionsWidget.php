<?php

namespace App\Filament\Sae\Widgets;

use Filament\Widgets\Widget;

class AccompagnementQuickActionsWidget extends Widget
{
    protected ?string $pollingInterval = null;

    protected string $view = 'filament.widgets.accompagnement.accompagnement-quick-actions-widget';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = -79;
}
