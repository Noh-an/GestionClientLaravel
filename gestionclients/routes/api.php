<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//l'URL /clients appelle la méthode index du contrôleur
Route::get('/clients', [ClientController::class, 'index']); 
// l'URL /clients appelle la méthode show du contrôleur (ClientController.php)
Route::get('/clients/{id}', [ClientController::class, 'show']);
// l'URL /clients appelle la méthode store du contrôleur (ClientController.php)
Route::post('/clients', [ClientController::class, 'store']);
// l'URL /clients appelle la méthode update du contrôleur (ClientController.php)
Route::put('/clients/{id}', [ClientController::class, 'update']);
// l'URL /clients appelle la méthode destroy du contrôleur (ClientController.php)
Route::delete('/clients/{id}', [ClientController::class, 'destroy']);

