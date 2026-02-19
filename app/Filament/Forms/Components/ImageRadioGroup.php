<?php

namespace App\Filament\Forms\Components;

use App\Models\Sae;
use Filament\Forms\Components\Field;

class ImageRadioGroup extends Field
{
    protected string $view = 'filament.forms.components.image-radio-group';

    public array $options = [];

    public $est_coach = false;

    public bool $disabled = false;


    public function options(array $options): static
    {
        $this->options = $options;

        return $this;
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    public function estCoach(bool $estCoach = false): static
    {
        $this->est_coach = $estCoach;

        return $this;
    }

    public function getEstCoach(): bool
    {
        return $this->est_coach;
    }



}


