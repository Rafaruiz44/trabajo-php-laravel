<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReclutaController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/reclutas', [ReclutaController::class, 'index']);
Route::post('/recluta', [ReclutaController::class, 'store']);
