<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ComiteSuiviController;
use App\Http\Controllers\CooperativesController;
 use App\Http\Controllers\CultureController;
use App\Http\Controllers\ComiteGestionController;
use App\Http\Controllers\DemandesAchatsController;

// PAGE D'ACCUEIL
Route::get('/welcome', [HomeController::class, 'index'])->name('welcome');

// COMITES DE SUIVI
Route::get('/comite-suivi/create/{cooperative}', [ComiteSuiviController::class, 'create'])->name('comiteSuivi.create');
Route::post('/comite-suivi/store', [ComiteSuiviController::class, 'store'])->name('comiteSuivi.store');
Route::get('/comite-suivi/{id}/edit', [ComiteSuiviController::class, 'edit'])->name('comiteSuivi.edit');
Route::put('/comite-suivi/{id}', [ComiteSuiviController::class, 'update'])->name('comiteSuivi.update');
Route::delete('/comite-suivi/{id}', [ComiteSuiviController::class, 'destroy'])->name('comiteSuivi.destroy');
 
// COMITES DE GESTION
Route::get('/comite-gestion', [ComiteGestionController::class, 'index'])->name('comite_gestion.index');
Route::get('/comite-gestion/create', [ComiteGestionController::class, 'create'])->name('comite_gestion.create');
Route::post('/comite-gestion/store', [ComiteGestionController::class, 'store'])->name('comite_gestion.store');
Route::get('/comite-gestion/{id}/edit', [ComiteGestionController::class, 'edit'])->name('comite_gestion.edit');
Route::post('/comite-gestion/{id}/update', [ComiteGestionController::class, 'update'])->name('comite_gestion.update');
Route::delete('/comite-gestion/{id}', [ComiteGestionController::class, 'destroy'])->name('comite_gestion.destroy');

// Demandes d'achat
Route::get('/demandes', [DemandesAchatsController::class, 'index'])->name('demandes.index');
Route::get('/demandes/create', [DemandesAchatsController::class, 'create'])->name('demandes.create');
Route::post('/demandes/store', [DemandesAchatsController::class, 'store'])->name('demandes.store');
Route::get('/demandes/{id}/edit', [DemandesAchatsController::class, 'edit'])->name('demandes.edit');
Route::post('/demandes/{id}/update', [DemandesAchatsController::class, 'update'])->name('demandes.update');
Route::delete('/demandes/{id}', [DemandesAchatsController::class, 'destroy'])->name('demandes.destroy');

// Historique
Route::get('/demandes/historique', [DemandesAchatsController::class, 'historique'])->name('demandes.historique');

// Coopératives
Route::get('/cooperatives', [CooperativesController::class, 'index'])->name('cooperatives.index');
Route::get('/cooperatives/create', [CooperativesController::class, 'create'])->name('cooperatives.create');
Route::post('/cooperatives/store', [CooperativesController::class, 'store'])->name('cooperatives.store');
Route::get('/cooperatives/{id}/edit', [CooperativesController::class, 'edit'])->name('cooperatives.edit');
Route::post('/cooperatives/{id}/update', [CooperativesController::class, 'update'])->name('cooperatives.update');
Route::delete('/cooperatives/{id}', [CooperativesController::class, 'destroy'])->name('cooperatives.destroy');

//Pour voir comité de gestion
Route::get('/cooperatives/{id}/gestion', [CooperativeController::class, 'gestion'])
    ->name('cooperatives.gestion');
    // Pour voir la comité de suivi
    Route::get('/cooperatives/{id}/suivi', [CooperativeController::class, 'suivi'])
    ->name('cooperatives.suivi');
//Pour voir membre
Route::get('/cooperatives/{id}/membres', [CooperativeController::class, 'membres'])
    ->name('cooperatives.membres');
   
//cultures

Route::get('/', [CultureController::class, 'index'])->name('home');
Route::post('/cultures/store', [CultureController::class, 'store'])->name('cultures.store');
Route::get('/cultures/{id}/edit', [CultureController::class, 'edit'])->name('cultures.edit');
Route::post('/cultures/{id}/update', [CultureController::class, 'update'])->name('cultures.update');
Route::delete('/cultures/{id}', [CultureController::class, 'destroy'])->name('cultures.destroy');




