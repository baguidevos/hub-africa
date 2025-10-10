<x-filament-panels::page>
    {{-- Page content --}}
       <form wire:submit="save">
        {{ $this->form }}

        {{-- <x-filament-panels::form.actions
            :actions="$this->getFormActions()"
        /> --}}

        <div class="mt-4">
            {{ $this->getFormActions() }}
        </div>
    </form>
</x-filament-panels::page>
