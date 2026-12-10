<?php

use App\Http\Controllers\AutoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/hola', function() {
    return response()->json([
        'mensaje' => 'Hola Mundo desde mi API'
    ]);
});

Route::get('/autos', [AutoController::class, 'index']); 
Route::get('/autos/{id}',[AutoController::class, 'show'])-> whereNumber('id');
Route::post('/autos', [AutoController::class, 'store']);
Route::put('/autos/{id}', [AutoController::class, 'update'])->whereNumber('id');
Route::delete('/autos/{id}', [AutoController::class, 'destroy'])->whereNumber('id');