<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum PostStatusEnum: string implements HasColor, HasLabel, HasIcon
{
    case DRAFT = 'draft';
    case PUBLISHED = 'published';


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
            self::DRAFT => __('Brouillon'),
            self::PUBLISHED => __('Publié'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::DRAFT => "warning",
            self::PUBLISHED => "success",
        };
    }

    public function getIcon(): string|BackedEnum|null
    {
       return match ($this) {
         self::DRAFT => Heroicon::Wrench,
           self::PUBLISHED => Heroicon::CheckCircle,
       };
    }
}
