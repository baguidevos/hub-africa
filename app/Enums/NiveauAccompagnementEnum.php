<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum NiveauAccompagnementEnum: string implements  HasColor, HasLabel, HasIcon
{
    case Preincubation = "pre_incubation";
    case Incubation = "incubation";
    case Acceleration = "accélération";

    /**
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::Preincubation => __('Pré incubation'),
            self::Incubation => __('Incubation'),
            self::Acceleration => __('Accélération'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Preincubation => "info",
            self::Incubation => "danger",
            self::Acceleration => "success",
        };
    }

    public function getIcon(): string|\BackedEnum|null
    {
        return match ($this) {
            self::Preincubation => Heroicon::Identification,
            self::Incubation => Heroicon::Envelope,
            self::Acceleration => Heroicon::ChartBar,
        };
    }
}
