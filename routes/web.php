<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MaterielController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\SortieStockController;
use App\Http\Controllers\AffectationController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profil utilisateur
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Materiels
Route::middleware(['auth'])->group(function () {
    Route::resource('materiels', MaterielController::class);
});

// Etat du stock / rapport
Route::get('/etat-stock',[RapportController::class,'etatStock'])->name('etat.stock');

// Sortie de stock
Route::get('/sortie', [SortieStockController::class, 'create'])->name('sortie.create');
Route::post('/sortie', [SortieStockController::class, 'store'])->name('sortie.store');

// Menu pour gérer les affectations (Ajouter / Modifier / Supprimer / Liste)
Route::get('/affectations/menu', function () {
    return view('affectations.menu'); 
})->middleware('auth')->name('affectations.menu');

// Routes Affectations (CRUD complet)
Route::middleware('auth')->group(function () {
    Route::resource('affectations', AffectationController::class);
});



require __DIR__.'/auth.php';