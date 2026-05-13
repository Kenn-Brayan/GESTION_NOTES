<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\NoteController;

Route::get('/', function () {
    return redirect()->route('etudiants.index');
});

// Routes pour les étudiants
Route::resource('etudiants', EtudiantController::class);

// Routes pour les matières
Route::resource('matieres', MatiereController::class);

// Routes pour les notes
Route::resource('notes', NoteController::class);
