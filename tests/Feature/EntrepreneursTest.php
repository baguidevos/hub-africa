<?php

use App\Filament\Coachs\Pages\Entrepreneurs;
use App\Models\Projet;
use App\Models\User;

use function Pest\Livewire\livewire;

it('can render the entrepreneurs page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(Entrepreneurs::getUrl())
        ->assertSuccessful();
});

it('lists entrepreneurs attached to the coach', function () {
    $coach = User::factory()->create();
    $otherCoach = User::factory()->create();

    // Create projects and attach to coaches
    // Assuming 'users' is the relationship for coaches on the Projet model
    $projet = Projet::factory()->create(['nom_du_projet' => 'Projet Assigned']);
    $projet->users()->attach($coach);

    $otherProjet = Projet::factory()->create(['nom_du_projet' => 'Projet Unassigned']);
    $otherProjet->users()->attach($otherCoach);

    $this->actingAs($coach);

    livewire(Entrepreneurs::class)
        ->assertCanSeeTableRecords([$projet])
        ->assertCanNotSeeTableRecords([$otherProjet])
        ->assertSee('Projet Assigned')
        ->assertDontSee('Projet Unassigned');
});

it('has the correct table columns', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    livewire(Entrepreneurs::class)
        ->assertTableColumnExists('entrepreneur.nom')
        ->assertTableColumnExists('entrepreneur.prenom')
        ->assertTableColumnExists('nom_du_projet')
        ->assertTableColumnExists('entrepreneur.sae.nom_sae');
});
