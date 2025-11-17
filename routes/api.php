<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfessorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\StatsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Routes publiques
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes des professeurs (publiques)
Route::get('/professors', [ProfessorController::class, 'index']);
Route::get('/professors/search', [ProfessorController::class, 'search']);
Route::get('/professors/popular', [ProfessorController::class, 'popular']);
Route::get('/professors/{id}', [ProfessorController::class, 'show']);

// Statistiques
Route::get('/stats/platform', [StatsController::class, 'platformStats']);
Route::get('/stats/professor', [StatsController::class, 'professorStats']);

// Routes protégées
Route::middleware(['auth:sanctum'])->group(function () {
    // Authentification
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Professeurs (modification)
    Route::put('/professors/{id}', [ProfessorController::class, 'update']);

    // Réservations
    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::put('/appointments/{id}/confirm', [AppointmentController::class, 'confirm']);
    Route::put('/appointments/{id}/cancel', [AppointmentController::class, 'cancel']);
    Route::put('/appointments/{id}/complete', [AppointmentController::class, 'complete']);

    // Avis
    Route::get('/reviews', [ReviewController::class, 'index']);
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::put('/reviews/{id}/respond', [ReviewController::class, 'respond']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);

    // Favoris
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites', [FavoriteController::class, 'store']);
    Route::delete('/favorites/{professorId}', [FavoriteController::class, 'destroy']);
    Route::get('/favorites/check/{professorId}', [FavoriteController::class, 'check']);
});
