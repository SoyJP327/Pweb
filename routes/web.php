<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\http\controllers\InventarioController;
use App\http\controllers\ProveedorController;
use App\http\controllers\VentaController;

use Illuminate\Support\Facades\Route;

Route::get('welcome', function () {
    return view('welcome');
});

Route::get('ejemplo', function () {
    return view('ejemplo');
});

Route::get('cv', function () {
    return view('cv');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
route::resource('categoria', CategoriaController::class);
route::resource('producto', ProductoController::class);
route::resource('inventario', InventarioController::class);
route::resource('proveedor', ProveedorController::class);
route::resource('venta', VentaController::class);
