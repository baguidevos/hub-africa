<?php

use App\Filament\Coachs\Pages\DataGroup;
use App\Models\Projet;
use App\Models\User;

use function Pest\Livewire\livewire;

it('can render the data group page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(DataGroup::getUrl())
        ->assertSuccessful();
});

it('lists projects attached to the coach in data group', function () {
    $coach = User::factory()->create();
    $otherCoach = User::factory()->create();

    $projet = Projet::factory()->create(['nom_du_projet' => 'Livrable Projet A']);
    $projet->users()->attach($coach);

    $otherProjet = Projet::factory()->create(['nom_du_projet' => 'Livrable Projet B']);
    $otherProjet->users()->attach($otherCoach);

    $this->actingAs($coach);

    livewire(DataGroup::class)
        ->assertSee('Livrable Projet A')
        ->assertDontSee('Livrable Projet B');
});

it('displays empty state when no projects are assigned', function () {
    $coach = User::factory()->create();

    $this->actingAs($coach);

    livewire(DataGroup::class)
        ->assertSee('Aucun document de projet')
        ->assertSee("Veuillez attendre une affectation d\'entrepreneur a suivre !");
});
