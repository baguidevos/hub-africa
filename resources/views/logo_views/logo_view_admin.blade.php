<div>
    @auth('admin')
        <div class="flex gap-2 items-center justify-center">
            <div class="w-[40px] h-[40px] flex items-center justify-center">
                <img class="rounded-full " src="{{ asset('images/koworkers.png') }}" width="50" height="50" alt="Logo">
            </div>
            <div>
                <span>WebMaster</span> <br>
                <span class="text-neutral-500 text-xs">{{ auth('admin')->user()->prenom }}
                    {{ auth('admin')->user()->nom }}</span>
            </div>


        </div>
    @endauth
    @guest('admin')
        <div class="flex gap-2 items-center justify-center mb-4">
            <a href="/" class="size-[40px] flex items-center justify-center">
                <img class="rounded-full " src="{{ asset('images/koworkers.png') }}" width="50" height="50"
                    alt="Logo">
            </a>
            {{-- <div>
                <span>Plateforme entrepreuneurial</span> <br>
                <span class="text-neutral-500 text-xs">IYBA-SEED</span>
            </div> --}}
        </div>
    @endguest

</div>
