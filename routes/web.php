<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\itemPerdidoController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/item', itemPerdidoController::class);
