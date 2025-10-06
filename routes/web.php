<?php

use Illuminate\Support\Facades\Route;

// Página de inicio redirige a la vista de estados
Route::get('/', function () {

    $token_copomex = env('TOKEN_COP0MEX', '');
    return view('estados',compact('token_copomex'));
});

// Rutas para los estados
Route::get('/estados', 'App\Http\Controllers\EstadosController@index');
Route::post('/estados', 'App\Http\Controllers\EstadosController@store');