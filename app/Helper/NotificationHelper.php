<?php

namespace App\Helper;

namespace App\Helper;


use Filament\Notifications\Notification;

class NotificationHelper
{

    public static function displayNotification($title, $message, $icon, $color, $duration = "",)
    {
       return Notification::make()
            ->title($title)
            ->body($message)
            ->icon($icon)
            ->iconColor($color)
            ->color($color)
            ->send();
    }
}
