<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum NiveauAccompagnementEnum: string implements HasColor, HasLabel, HasIcon
{
    case Preincubation = "pre_incubation";
    case Incubation = "incubation";
    case Acceleration = "accélération";
    case Financement = "financement";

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
            self::Preincubation => __('Préincubation (vous êtes à l’étape d’idée ou de prototypage)'),
            self::Incubation => __('Incubation (vous avez déjà validé votre prototype et un modèle économique et vous voulez être accompagné-e au marché)'),
            self::Acceleration => __('Accélération (vous maîtrisez votre marché, vous êtes en croissance et vous voulez mobiliser des ressources pour passer à l’échelle)'),
            self::Financement => __('Financement (vous maîtrisez votre marché, vous êtes en croissance et vous voulez mobiliser des ressources pour passer à l’échelle)'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Preincubation => "info",
            self::Incubation => "danger",
            self::Acceleration => "success",
            self::Financement => "warning",
        };
    }

    public function getIcon(): string|\BackedEnum|null
    {
        return match ($this) {
            self::Preincubation => Heroicon::Identification,
            self::Incubation => Heroicon::Envelope,
            self::Acceleration => Heroicon::ChartBar,
            self::Financement => Heroicon::CurrencyDollar,
        };
    }
}
