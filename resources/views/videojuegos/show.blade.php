@extends('layouts.app')

@section('content')
    <h1>{{ $videojuego['nombre'] }}</h1>
    <h2>Detalle del videojuego</h2>

    <div class="card">
        <p><strong>ID:</strong> {{ $videojuego['id'] }}</p>
        <p><strong>Plataforma:</strong> {{ $videojuego['plataforma'] }}</p>
        <p><strong>Precio:</strong> <span class="precio">{{ number_format($videojuego['precio'], 2) }} €</span></p>
    </div>

    <a href="{{ url('/videojuegos') }}" class="btn-volver">Volver al listado</a>
@endsection