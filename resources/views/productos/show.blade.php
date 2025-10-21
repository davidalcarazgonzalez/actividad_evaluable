@extends('layouts.app')

@section('title', "Producto: {$producto->nombre}")
@section('heading', $producto->nombre)

@section('content')
    <article>
        <p><strong>Descripción:</strong> {{ $producto->descripcion ?? '—' }}</p>
        <p><strong>Precio:</strong> {{ number_format($producto->precio, 2, ',', '.') }} €</p>
        <p><strong>Stock:</strong> {{ $producto->stock }}</p>
        <p>
            <a href="{{ route('productos.index') }}">← Volver al listado</a>
        </p>
    </article>
@endsection
