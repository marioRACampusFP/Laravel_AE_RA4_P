@extends('layouts.app')

@section('content')
    <h1>Estadísticas del catálogo</h1>
    <h2>Resumen general</h2>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="numero">{{ $totalVideojuegos }}</span>
            <span class="label">Total de videojuegos</span>
        </div>

        <div class="stat-card">
            <span class="numero">{{ $numeroPlataformas }}</span>
            <span class="label">Plataformas diferentes</span>
        </div>

        <div class="stat-card">
            <span class="numero">{{ $precioMedio }} €</span>
            <span class="label">Precio medio</span>
        </div>
    </div>

    <a href="{{ url('/videojuegos') }}" class="btn-volver">← Volver al listado</a>
@endsection