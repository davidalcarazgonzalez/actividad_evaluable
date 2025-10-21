<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Producto_DA_Controller;

Route::get('/', fn () => redirect()->route('productos.index'));

Route::name('productos.')->prefix('productos')->group(function () {
    Route::get('/', [Producto_DA_Controller::class, 'index'])->name('index');
    Route::get('/{producto}', [Producto_DA_Controller::class, 'show'])->name('show');
});
