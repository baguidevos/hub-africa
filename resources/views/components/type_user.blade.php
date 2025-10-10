{{-- @auth
    <div class="flex flex-col items-start justify-center">
        <span>
            @auth('entrepreneur')
                {{auth()->guard('entrepreneur')->user()->nom}}

            @endauth

            @auth('web')

                {{auth()->user()->name}}
            @endauth

        </span>
        <span class="font-extrabold">
            @if(auth()->user()->typeUser)

                {{auth()->user()->typeUser->libelle}}
            @else
                Entrepreneur
            @endif
        </span>
    </div>
@endauth --}}
