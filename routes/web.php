<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PublicZooController;
use App\Http\Controllers\VeterinarianController;
use Illuminate\Support\Facades\Route;

// Parcours public : accueil, fiche animal (avec compteur NoSQL), avis & contact
Route::get('/', [PublicZooController::class, 'home'])->name('home');
Route::get('/horaires', [PublicZooController::class, 'hours'])->name('hours');
Route::get('/animaux/{animal}', [PublicZooController::class, 'showAnimal'])->name('animals.show');
Route::post('/avis', [PublicZooController::class, 'storeReview'])->name('reviews.store');
Route::post('/contact', [PublicZooController::class, 'storeContact'])->name('contact.store');

// Authentification interne (admin, employee, veterinarian)
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Espace Employé : alimentation des animaux & modération des avis
Route::middleware(['auth', 'role:employee'])
    ->prefix('employe')
    ->name('employee.')
    ->group(function () {
        Route::get('/tableau-de-bord', [EmployeeController::class, 'dashboard'])->name('dashboard');
        Route::patch('/animaux/{animal}/image', [EmployeeController::class, 'updateAnimalImage'])->name('animals.image.update');
        Route::post('/consommations', [EmployeeController::class, 'storeFoodConsumption'])->name('consumptions.store');
        Route::patch('/avis/{review}/approuver', [EmployeeController::class, 'approveReview'])->name('reviews.approve');
        Route::delete('/avis/{review}', [EmployeeController::class, 'rejectReview'])->name('reviews.reject');
    });

// Espace Vétérinaire : rapports vétérinaires & commentaires d'habitat
Route::middleware(['auth', 'role:veterinarian'])
    ->prefix('veterinaire')
    ->name('vet.')
    ->group(function () {
        Route::get('/tableau-de-bord', [VeterinarianController::class, 'dashboard'])->name('dashboard');
        Route::post('/rapports-veterinaires', [VeterinarianController::class, 'storeReport'])->name('reports.store');
        Route::patch('/habitats/{habitat}/commentaire', [VeterinarianController::class, 'updateHabitatComment'])->name('habitats.comment');
    });

// Routes dédiées à l'administration
require __DIR__.'/admin.php';