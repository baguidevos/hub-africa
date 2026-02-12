<x-filament-panels::page.simple>
    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_REGISTER_FORM_BEFORE) }}
    <x-slot name="heading">
        {{ $this->getHeading() }}
    </x-slot>

    <x-slot name="subheading">
        {{ $this->getSubheading() }}

        {{ $this->loginAction }}
    </x-slot>

    <form wire:submit="create">
        {{ $this->form }}

        <div class="mt-4" style="margin-top: 10px;">
            {{ $this->registerAction() }}
        </div>
    </form>

</x-filament-panels::page.simple>
