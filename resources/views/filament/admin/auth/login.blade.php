<x-filament-panels::page.simple>
    <x-slot name="heading">
        <div class="flex flex-col items-center gap-2">
            <x-filament::icon icon="heroicon-o-shield-check" class="h-10 w-10 text-primary-600" />
            <span>{{ $this->getHeading() }}</span>
        </div>
    </x-slot>

    <x-slot name="subheading">
        {{ $this->getSubheading() }}
    </x-slot>

    <div class="mt-8">
        <form wire:submit="authenticate">
            {{ $this->form }}

            {{-- <x-filament-panels::form.actions :actions="$this->getCachedFormActions()" :full-width="$this->hasFullWidthFormActions()" /> --}}
            <div class="mt-4">
                {{ $this->formActions() }}
            </div>
        </form>
    </div>

    <div class="mt-6 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} Hub-Africa. {{ __('Tous droits réservés.') }}
    </div>
</x-filament-panels::page.simple>
