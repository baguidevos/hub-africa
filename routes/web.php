<?php

use App\Livewire\FormRenderer;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

// Route::get('/entrepreneur/projet/{record}/view', \App\Livewire\Filament\Entrepreneur\ProjectView::class)->name('entrepreneur.projet-record.view');


// // ✅ ROUTES PUBLIQUES POUR LES FORMULAIRES
// Route::prefix('forms')->group(function () {
//     // Affichage public d'un formulaire
//     Route::get('/{form}', FormRenderer::class)->name('forms.show');

//     // API pour les formulaires (optionnel)
//     Route::get('/api/{form:uuid}/definition', function ($form) {
//         return response()->json([
//             'form' => $form->only(['uuid', 'title', 'description']),
//             'fields' => $form->fields,
//             'settings' => $form->getSettingsWithDefaults(),
//         ]);
//     })->name('forms.api.definition');
// });


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
