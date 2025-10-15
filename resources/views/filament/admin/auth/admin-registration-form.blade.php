{{--<x-filament-panels::layout.simple>--}}
    <div class="">
        <div class="flex justify-center items-center gap-6 w-full py-10">
            <img class="block" src="{{asset('images/Image1.png')}}" alt="Logo" width="122" height="100">
            <span>Inscription de l'admin</span>
        </div>

        <form action="" wire:submit="create">
            <div>
                {{$this->form}}
            </div>

        </form>

    </div>
{{--</x-filament-panels::layout.simple>--}}
