@extends('layouts.app')

@section('content')
    <h1>Catálogo de Videojuegos</h1>
    <h2>Listado completo</h2>

    @foreach($videojuegos as $juego)
        <div class="card">
            <a href="{{ url('/videojuegos/' . $juego['id']) }}">
                {{ $juego['nombre'] }}
            </a>
            <div class="meta">
                {{ $juego['plataforma'] }} · 
                <span class="precio">{{ number_format($juego['precio'], 2) }} €</span>
            </div>
        </div>
    @endforeach
@endsection