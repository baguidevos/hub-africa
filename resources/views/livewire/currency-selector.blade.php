<x-filament::input.wrapper>
    <x-filament::input.select wire:model.live="selectedCurrency" id="currency-selector">
        <option value="XOF">XOF (FCFA)</option>
        <option value="USD">USD ($)</option>
        <option value="EUR">EUR (€)</option>
    </x-filament::input.select>

    {{-- <span>
        {{ $this->selectedCurrency }}
    </span> --}}
</x-filament::input.wrapper>
