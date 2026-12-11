<?php

use App\Http\Controllers\AllergeenController;
use App\Http\Controllers\LeverancierController;
use App\Http\Controllers\MagazijnController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Magazijn
    Route::get('/magazijn', [MagazijnController::class, 'index'])->name('magazijn.index');
    Route::get('/magazijn/leveringsinfo/{productId}', [MagazijnController::class, 'leveringsInfo'])->name('magazijn.leveringsinfo');
    Route::get('/magazijn/allergeeninfo/{productId}', [MagazijnController::class, 'allergeenInfo'])->name('magazijn.allergeeninfo');

    // Opdracht 02: Leveranciers & Leveringen
    Route::get('/leveranciers', [LeverancierController::class, 'index'])->name('leveranciers.index');
    Route::get('/leveranciers/{leverancierId}/producten', [LeverancierController::class, 'geleverdeProducten'])->name('leveranciers.producten');
    Route::get('/leveranciers/{leverancierId}/producten/{productId}/levering', [LeverancierController::class, 'leveringProductForm'])->name('leveranciers.levering.create');
    Route::post('/leveranciers/{leverancierId}/producten/{productId}/levering', [LeverancierController::class, 'storeLevering'])->name('leveranciers.levering.store');

    // Opdracht 03: Wijzigen Leveranciers
    Route::get('/leveranciers/wijzigen', [LeverancierController::class, 'wijzigenIndex'])->name('leveranciers.wijzigen.index');
    Route::get('/leveranciers/{leverancierId}/details', [LeverancierController::class, 'details'])->name('leveranciers.details');
    Route::get('/leveranciers/{leverancierId}/wijzig', [LeverancierController::class, 'edit'])->name('leveranciers.edit');
    Route::put('/leveranciers/{leverancierId}', [LeverancierController::class, 'update'])->name('leveranciers.update');

    // Opdracht 04: Overzicht Allergenen
    Route::get('/allergenen', [AllergeenController::class, 'index'])->name('allergenen.index');
    Route::get('/allergenen/product/{productId}/leverancier', [AllergeenController::class, 'leverancierGegevens'])->name('allergenen.leverancier');
});

require __DIR__.'/auth.php';
