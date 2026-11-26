@extends('layouts.app')

@section('content')
    <h1>Videojuegos de {{ $plataforma ?? 'plataforma' }}</h1>
    <h2>Resultados del filtro</h2>

    @if(count($videojuegos) > 0)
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
    @else
        <div class="empty">
            No se encontraron videojuegos para la plataforma "{{ $plataforma }}".
        </div>
    @endif

    <a href="{{ url('/videojuegos') }}" class="btn-volver">← Volver al listado</a>
@endsection