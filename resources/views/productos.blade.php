@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')
    <h2>Lista de productos</h2>

    <p>Estos productos fueron enviados desde la ruta hacia la vista.</p>

    @forelse($productos as $producto)
        <div class="producto">
            <h3>{{ $producto['nombre'] }}</h3>

            <p>Precio: {{ $producto['precio'] }}</p>

            @if($producto['precio'] > 3000)
                <p>Producto destacado</p>
            @endif
        </div>
    @empty
        <p>Actualmente no hay productos disponibles.</p>
    @endforelse
@endsection