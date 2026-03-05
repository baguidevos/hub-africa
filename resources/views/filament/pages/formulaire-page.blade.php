<x-filament-panels::page>
    <div class="space-y-6">
        <form wire:submit="save">
            {{ $this->form }}

            <div class="mt-8 flex items-center justify-end gap-3 flex-wrap">
                <x-filament::button
                    type="submit"
                    :loading-indicator="true"
                    color="success"
                    icon="heroicon-m-check-circle"
                    size="lg"
                >
                    Enregistrer les modifications
                </x-filament::button>
            </div>
        </form>
    </div>
</x-filament-panels::page>
