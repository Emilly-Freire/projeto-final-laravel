<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\itemPerdidoController;
use App\Http\Controllers\itemAchadoController;
use App\Http\Controllers\EntregaController;

Route::get('/home', function () {
    return view('home');
})->name('home')->middleware(['auth', 'verified']);

Route::resource('/item', itemPerdidoController::class)
    ->middleware(['auth', 'verified']);

Route::resource('/itemAchado', itemAchadoController::class)
    ->middleware(['auth', 'verified']);

Route::resource('/entrega', EntregaController::class)
    ->except(['create', 'edit'])
    ->middleware(['auth', 'verified']);

Route::get('/item/create', [itemPerdidoController::class, 'create'])->name('item.create');
Route::get('/item/{item}/edit', [itemPerdidoController::class, 'edit'])->name('item.edit');
Route::get('/item/{item}', [itemPerdidoController::class, 'show'])->name('item.show');

Route::get('/entrega/{item}/create', [EntregaController::class, 'create'])->name('entrega.create')
    ->middleware(['auth', 'verified']);
Route::get('/entrega/{entrega}/edit', [EntregaController::class, 'edit'])->name('entrega.edit')
    ->middleware(['auth', 'verified']);
Route::get('/entrega/{entrega}', [EntregaController::class, 'show'])->name('entrega.show')
    ->middleware(['auth', 'verified']);