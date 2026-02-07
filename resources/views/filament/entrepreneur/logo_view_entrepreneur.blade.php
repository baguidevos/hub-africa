<div>
    @auth('entrepreneur')
        <div class="flex gap-2 items-center justify-center">
            <div class="w-[40px] h-[40px] flex items-center justify-center">
                <img class="rounded-full "
                    src="{{ asset('') }}storage/{{ auth()->guard('entrepreneur')->user()?->sae?->logo }}" alt="Logo">
            </div>
            <div>
                <span>SAE {{ auth()->guard('entrepreneur')->user()?->sae?->nom_sae }}</span> <br>
                <span
                    class="text-neutral-500 text-xs">{{ auth()->guard('entrepreneur')->user()?->sae?->nom_universite }}</span>
            </div>


        </div>
    @endauth
    @guest('entrepreneur')
        <div class="flex gap-2 items-center justify-center mb-16">
            <a href="/" class="flex items-center justify-center">
                <img class="rounded-full " src="{{ asset('images/koworkers.png') }}" width="200" height="200"
                    alt="Logo">
            </a>
            {{-- <div>
                <span>Plateforme entrepreuneurial</span> <br>
                <span class="text-neutral-500 text-xs">IYBA-SEED</span>
            </div> --}}
        </div>
    @endguest

</div>
