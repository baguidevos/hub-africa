<div>
    @auth
        <div class="flex gap-2 items-center justify-center">
            <div class="w-[40px] h-[40px] flex items-center justify-center">
                <img class="rounded-full " src="{{asset('')}}/storage/{{auth()->guard('entrepreneur')->user()->saes()->latest()->first()['logo']}}"
                    alt="Logo">
            </div>
            <div>
                <span>SAE {{auth()->guard('entrepreneur')->user()->saes()->latest()->first()['nom_sae']}}</span> <br>
                <span class="text-neutral-500 text-xs">{{auth()->guard('entrepreneur')->user()->saes()->latest()->first()['nom_universite']}}</span>
            </div>


        </div>
            @endauth
        @guest
            <div class="flex gap-2 items-center justify-center mb-4">
                <div class="size-5 flex items-center justify-center">
                    <img class="rounded-full " src="{{asset('images/Image1.png')}}"
                         width="50" height="50" alt="Logo">
                </div>
                <div>
                    <span>Plateforme entrepreuneurial</span> <br>
                    <span class="text-neutral-500 text-xs">IYBA-SEED</span>
                </div>
            </div>
        @endguest

</div>
