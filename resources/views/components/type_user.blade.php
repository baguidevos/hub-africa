@auth
    <div class="flex flex-col items-start justify-center">
        @auth('entrepreneur')
            <span>
                <p>{{auth()->guard('entrepreneur')->user()?->nom}}</p>
                <p>
                    <b>Entrepreneur</b>
                </p>
            </span>
        @endauth

        @auth('web')
            <span>
                <p>{{auth()->user()?->name}}</p>
                <p>
                    <b>{{auth()->user()?->typeUser?->libelle ?? ''}}</b>
                </p>
            </span>
        @endauth

        @auth('admin')
            <span>
                <p>{{auth()->guard('admin')->user()->nom}}</p>
                <p>
                    <b>{{auth()->guard('admin')->user()->role ?? 'Admin'}}</b>
                </p>
            </span>
        @endauth
    </div>
@endauth
