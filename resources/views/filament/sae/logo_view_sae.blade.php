<div>
    @auth('web')
        @if (auth()->guard('web')->check() && auth()->guard('web')->user()->isResponsable())
            <div class="flex gap-2 items-center justify-center">
                <div class="w-[40px] h-[40px] flex items-center justify-center">
                    <img class="rounded-full " src="{{ asset('') }}storage/{{ auth('web')->user()?->sae?->nom_logo }}"
                        alt="Logo">
                </div>
                <div>
                    <span>SAE {{ auth('web')->user()?->sae?->nom_sae }}</span> <br>
                    <span class="text-neutral-500 text-xs">{{ auth('web')->user()?->sae?->nom_universite }}</span>
                </div>


            </div>
        @else
            <div class="flex gap-2 items-center justify-center mb-4">
                <a href="/" class="flex items-center justify-center">
                    <img class="rounded-full " src="{{ asset('images/koworkers.png') }}" width="200" height="200"
                        alt="Logo">
                </a>
            </div>
        @endif
    @endauth

</div>
