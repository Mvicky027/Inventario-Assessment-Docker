<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductoController;

// Ver productos

Route::get("/", [HomeController::class, 'home'])->name('home');
Route::get("/productos", [ProductoController::class, "index"])-> name("productos.index");
Route::get('/productos/{id}', [ProductoController::class, 'show']) ->name('productos.show');
Route::get("/productos/create", [ProductoController::class, 'create'])->name('productos.create');
Route::post("/productos", [ProductoController::class, 'store'])->name('productos.store');
Route::get("/productos/{id}/editar", [ProductoController::class, 'edit'])->name('productos.edit');
Route::put("/productos/{id}", [ProductoController::class, 'update'])->name('productos.update');
Route::delete("/productos/{id}", [ProductoController::class, 'destroy'])->name('productos.destroy');

//index --> productos.index
//show -->productos.show
//create -->productos.create
//store -->productos.store
//
