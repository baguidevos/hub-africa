
    <!-- Card -->
{{--@ds(\Illuminate\Support\Facades\Storage::url($getRecord()->logo))--}}

        <div
            class="max-w-md w-full rounded-xl overflow-hidden transform transition duration-500 hover:scale-105">
            <div class="relative">
                <img class="w-full h-64 object-cover"
                     src="{{\Illuminate\Support\Facades\Storage::temporaryUrl($getRecord()?->affiche ?? asset('placeholder.jpg'),  3600) }}"
                     alt="Nature scene">
                <div class="absolute top-0 right-0 text-white px-2 py-1 m-2 rounded-md text-sm font-semibold">
                    <x-filament::badge>
                        ODD : {{$getRecord()->odd}}
                    </x-filament::badge>
                </div>
            </div>
            <div class="p-6">
                <div class="flex items-center gap-6 mb-4 justify-start">
                    <img class="size-16 rounded-full object-cover"
                         src="{{\Illuminate\Support\Facades\Storage::temporaryUrl($getRecord()?->logo ?? asset('placeholder.jpg'),  3600) }}"
                         alt="Nature scene">

                    <h6 class="dark:text-white text-gray-800">
                        <span>Titre</span><br>
                        <span class="font-bold">
                            {{ $getRecord()->nom_du_projet }}
                        </span>
                    </h6>
                </div>
                <h3>
                    <span>Problématique</span>
                </h3>
                <p class="text-gray-600 dark:text-white mb-4">{{ \Filament\Schemas\Components\Html::make(str()->limit($getRecord()?->problematique, 100)) }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-xl font-semibold text-gray-800 dark:text-white">Porteur: </span>
                    <span class="text-xl font-semibold text-gray-800 dark:text-white">{{ $getRecord()?->entrepreneur?->nom }}</span>

                </div>
            </div>
{{-- 
            <x-filament::modal width="xs">
                <x-slot name="trigger">
                    Trigger Content
                </x-slot>

                <x-slot name="heading">
                    Modal Heading
                </x-slot>

                Modal content

                <x-slot name="footer">
                    <x-filament::button wire:click="confirmAction">
                        Confirm
                    </x-filament::button>
                </x-slot>
            </x-filament::modal> --}}
        </div>
