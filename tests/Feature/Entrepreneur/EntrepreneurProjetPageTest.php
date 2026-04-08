<?php

use App\Filament\Entrepreneur\Pages\Projet;
use App\Models\Entrepreneur;
use App\Models\Projet as ModelsProjet;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('entrepreneur'));
});

it('can render entrepreneur project page', function () {
    $entrepreneur = Entrepreneur::factory()->create();
    $projet = ModelsProjet::factory()->create(['entrepreneur_id' => $entrepreneur->id]);

    $this->actingAs($entrepreneur, 'entrepreneur')
        ->get(Projet::getUrl())
        ->assertSuccessful();
});

it('can see project data in the form', function () {
    $entrepreneur = Entrepreneur::factory()->create();
    $projet = ModelsProjet::factory()->create([
        'entrepreneur_id' => $entrepreneur->id,
        'nom_du_projet' => 'My Awesome Project',
        'problematique' => 'Some problem',
    ]);

    livewire(Projet::class)
        ->actingAs($entrepreneur, 'entrepreneur')
        ->assertFormSet([
            'nom_du_projet' => 'My Awesome Project',
            'problematique' => 'Some problem',
        ]);
});

it('has the correct labels for standardized fields', function () {
    $entrepreneur = Entrepreneur::factory()->create();
    ModelsProjet::factory()->create(['entrepreneur_id' => $entrepreneur->id]);

    livewire(Projet::class)
        ->actingAs($entrepreneur, 'entrepreneur')
        ->assertFormFieldExists('odd', function ($component) {
            return $component->getLabel() === 'ODD';
        })
        ->assertFormFieldExists('montant_investi', function ($component) {
            return $component->getLabel() === 'Apport personnel dans le projet';
        });
});

it('can update project data', function () {
    $entrepreneur = Entrepreneur::factory()->create();
    $projet = ModelsProjet::factory()->create(['entrepreneur_id' => $entrepreneur->id]);

    livewire(Projet::class)
        ->actingAs($entrepreneur, 'entrepreneur')
        ->fillForm([
            'nom_du_projet' => 'Updated Project Name',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('projets', [
        'id' => $projet->id,
        'nom_du_projet' => 'Updated Project Name',
    ]);
});
