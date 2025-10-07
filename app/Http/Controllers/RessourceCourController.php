<?php

namespace App\Http\Controllers;

use App\Http\Resources\RessourceCourResource;
use App\Models\RessourceCour;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class RessourceCourController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('viewAny', RessourceCour::class);

        return RessourceCourResource::collection(RessourceCour::all());
    }

    public function store(Request $request)
    {
        $this->authorize('create', RessourceCour::class);

        $data = $request->validate([
            'chemin_de_la_ressource' => ['required'],
            'lien_drive_de_la_ressource' => ['required'],
            'type_de_la_ressource' => ['required'],
            'cours_id' => ['required', 'exists:cours'],
        ]);

        return new RessourceCourResource(RessourceCour::create($data));
    }

    public function show(RessourceCour $ressourceCour)
    {
        $this->authorize('view', $ressourceCour);

        return new RessourceCourResource($ressourceCour);
    }

    public function update(Request $request, RessourceCour $ressourceCour)
    {
        $this->authorize('update', $ressourceCour);

        $data = $request->validate([
            'chemin_de_la_ressource' => ['required'],
            'lien_drive_de_la_ressource' => ['required'],
            'type_de_la_ressource' => ['required'],
            'cours_id' => ['required', 'exists:cours'],
        ]);

        $ressourceCour->update($data);

        return new RessourceCourResource($ressourceCour);
    }

    public function destroy(RessourceCour $ressourceCour)
    {
        $this->authorize('delete', $ressourceCour);

        $ressourceCour->delete();

        return response()->json();
    }
}
