<x-filament-panels::page.simple>
    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_REGISTER_FORM_BEFORE) }}

    {{-- Page content --}}

    <div>
        <div class="">
            {{-- <div class="flex justify-center items-center gap-6 w-full py-10">
            <img class="block" src="{{ asset('images/Image1.png') }}" alt="Logo" width="122" height="100">
            <span>Inscription du responsable de Sae</span>
        </div> --}}

            <div class="mt-10">
                <x-slot name="heading">
                    {{ $this->getHeading() }}
                </x-slot>

                <x-slot name="subheading">
                    {{ $this->getSubheading() }}

                    {{ $this->loginAction }}
                </x-slot>
            </div>

            <form action="" wire:submit="create">
                <div>
                    {{ $this->form }}
                </div>
            </form>

        </div>

        @livewire('notifications')
    </div>

</x-filament-panels::page.simple>
