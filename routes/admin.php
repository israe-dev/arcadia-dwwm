<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/tableau-de-bord', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::patch('/horaires', [AdminController::class, 'updateHours'])->name('hours.update');
        Route::post('/carrousel', [AdminController::class, 'storeHomepageSlide'])->name('slides.store');
        Route::patch('/carrousel/{homepageSlide}', [AdminController::class, 'updateHomepageSlide'])->name('slides.update');
        Route::delete('/carrousel/{homepageSlide}', [AdminController::class, 'destroyHomepageSlide'])->name('slides.destroy');
        Route::post('/habitats', [AdminController::class, 'storeHabitat'])->name('habitats.store');
        Route::patch('/habitats/{habitat}', [AdminController::class, 'updateHabitat'])->name('habitats.update');
        Route::delete('/habitats/{habitat}', [AdminController::class, 'destroyHabitat'])->name('habitats.destroy');
        Route::post('/animaux', [AdminController::class, 'storeAnimal'])->name('animals.store');
        Route::patch('/animaux/{animal}', [AdminController::class, 'updateAnimal'])->name('animals.update');
        Route::delete('/animaux/{animal}', [AdminController::class, 'destroyAnimal'])->name('animals.destroy');
    });