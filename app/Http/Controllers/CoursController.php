<?php

namespace App\Http\Controllers;

use App\Http\Resources\CoursResource;
use App\Models\Cour;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class CoursController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('viewAny', Cour::class);

        return CoursResource::collection(Cour::all());
    }

    public function store(Request $request)
    {
        $this->authorize('create', Cour::class);

        $data = $request->validate([
            'nom_du_cours' => ['required'],
            'resume_du_cours' => ['required'],
            'ressources_du_cours' => ['required'],
            'est_public' => ['boolean'],
            'etape_accompagnement' => ['required'],
        ]);

        return new CoursResource(Cour::create($data));
    }

    public function show(Cour $cours)
    {
        $this->authorize('view', $cours);

        return new CoursResource($cours);
    }

    public function update(Request $request, Cour $cours)
    {
        $this->authorize('update', $cours);

        $data = $request->validate([
            'nom_du_cours' => ['required'],
            'resume_du_cours' => ['required'],
            'ressources_du_cours' => ['required'],
            'est_public' => ['boolean'],
            'etape_accompagnement' => ['required'],
        ]);

        $cours->update($data);

        return new CoursResource($cours);
    }

    public function destroy(Cour $cours)
    {
        $this->authorize('delete', $cours);

        $cours->delete();

        return response()->json();
    }
}
