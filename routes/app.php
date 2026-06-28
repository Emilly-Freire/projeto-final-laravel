<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\itemPerdidoController;

Route::get('/home', function () {
    return view('home');
})->name('home')->middleware(['auth', 'verified']);

Route::resource('/item', itemPerdidoController::class)
    ->middleware(['auth', 'verified']);

Route::get('/item/create', [itemPerdidoController::class, 'create'])->name('item.create');