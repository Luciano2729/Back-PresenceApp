<?php

use Illuminate\Http\Request;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Route pour l'inscription
Route::post('/register', [App\Http\Controllers\UserController::class, 'store']);

// Route pour la connexion
Route::post('/login', [App\Http\Controllers\UserController::class, 'login']);

// Routes pour la gestion des utilisateurs
Route::get('/users', [App\Http\Controllers\UserController::class, 'index']);
Route::get('/users/{id}', [App\Http\Controllers\UserController::class, 'show']);
Route::put('/users/{id}', [App\Http\Controllers\UserController::class, 'update']);
Route::delete('/users/{id}', [App\Http\Controllers\UserController::class, 'destroy']);

// Route pour accepter un utilisateur
Route::post('/users/{id}/accept', [App\Http\Controllers\UserController::class, 'acceptUser']);

// Routes pour la gestion des pointages
Route::get('/pointages', [App\Http\Controllers\PointageController::class, 'index']);
Route::post('/pointages', [App\Http\Controllers\PointageController::class, 'store']);
Route::get('/pointages/filtered', [App\Http\Controllers\PointageController::class, 'getFilteredPointages']);