<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/test',[TestController::class,'envia_teste']);

Route::get('/soma',[TestController::class,'soma']);


Route::post('/soma',[TestController::class,'salva_carro']);

Route::get('/exibe_carro/{id}',[TestController::class,'exibe_carro']);


Route::get('/carro_exibe',[TestController::class,'todos_carros']);

Route::post('/salva_carro',[TestController::class,'salva_carro']);


Route::post('/salva_suplementacao',[TestController::class,'salva_suplemento']);
