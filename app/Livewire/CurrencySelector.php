<?php

namespace App\Livewire;

use Livewire\Component;

class CurrencySelector extends Component
{
    public string $selectedCurrency = 'XOF';

    public function mount(): void
    {
        $this->selectedCurrency = session('selectedCurrency', 'XOF');
    }

    public function updatedSelectedCurrency($value): void
    {
        session(['selectedCurrency' => $value]);

        // Dispatch event to notify other components if needed
        $this->dispatch('currencyChanged', currency: $value);

        // Optionally refresh the current page to ensure all components react to the session change
        $this->redirect(request()->header('Referer'));
    }

    public function render()
    {
        return view('livewire.currency-selector');
    }
}
