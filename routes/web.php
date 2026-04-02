<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConnexionController;
use App\Http\Controllers\GestionController;
use App\Http\Middleware\CheckSession;


Route::get('/', function () {
    return view('Connexion');
})->name('login');
Route::post('/login', [ConnexionController::class, 'Con']);

// Route pour traiter le formulaire de connexion
Route::post('/login' , [App\Http\Controllers\ConnexionController::class, 'login']);
Route::get('/logout', [App\Http\Controllers\ConnexionController::class, 'logout'])->name('logout');

Route::get('/accueil', function (){
    return view('accueil');
});
// route par afficher la page de gestion des praticiens
Route::middleware([CheckSession::class])->group(function () {
    Route::get('/gestion', [App\Http\Controllers\GestionController::class, 'MontrerPageGestion'])->name('gestion.index');
    Route::get('/gestion/{id}', [App\Http\Controllers\GestionController::class, 'showPraticien' ])->name('gestion.show');
    Route::post('/gestion/{id}', [App\Http\Controllers\GestionController::class, 'modifierAnciennete'])->name('gestion.update');
});
