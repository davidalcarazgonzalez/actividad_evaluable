@extends('layouts.app')

@section('title','Productos')
@section('heading','Listado de productos')

@section('content')
    @if($productos->count())
        <table role="grid">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th class="text-center">Precio (€)</th>
                    <th class="text-center">Stock</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @foreach($productos as $p)
                <tr>
                    <td>{{ $p->nombre }}</td>
                    <td class="text-center">{{ number_format($p->precio, 2, ',', '.') }}</td>
                    <td class="text-center">{{ $p->stock }}</td>
                    <td class="text-right">
                        <a href="{{ route('productos.show', $p) }}">Ver</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{ $productos->links() }}
    @else
        <article role="alert">No hay productos todavía.</article>
    @endif
@endsection
