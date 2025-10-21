<?php

namespace App\Http\Controllers;

use App\Models\Producto_DA;  // 👈 Este import es clave
use Illuminate\Contracts\View\View;

class Producto_DA_Controller extends Controller
{
    public function index(): View
    {
        $productos = Producto_DA::query()->orderBy('nombre')->paginate(10);
        return view('productos.index', compact('productos'));
    }

    public function show(Producto_DA $producto): View
    {
        return view('productos.show', compact('producto'));
    }
}
