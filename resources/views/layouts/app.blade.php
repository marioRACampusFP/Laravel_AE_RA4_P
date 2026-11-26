
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Videojuegos</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #0f172a;
            color: white;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        h1 {
            color: #ffffff;
        }

        .nav {
            margin-bottom: 30px;
        }

        .nav a {
            display: inline-block;
            background-color: #1e293b;
            color: white;
            text-decoration: none;
            padding: 10px;
            margin: 5px;
            border-radius: 5px;
        }

        .nav a:hover {
            background-color: #fcfcfc;
            color: black;
        }

        .card, .stat-card, .empty {
            background-color: #1e293b;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .card a {
            color: #feffff;
            text-decoration: none;
        }

        .meta {
            color: #94a3b8;
        }

        .precio {
            color: #4ade80;
            font-weight: bold;
        }

        .stats-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .stat-card {
            flex: 1;
            text-align: center;
        }

        .numero {
            display: block;
            color: #38bdf8;
            font-size: 30px;
        }

        .label {
            color: #94a3b8;
        }

        .btn-volver {
            display: inline-block;
            background-color: #334155;
            color: white;
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="nav">
            <a href="{{ url('/videojuegos') }}">Todos los juegos</a>
            <a href="{{ url('/videojuegos/plataformas?plataforma=PC') }}">PC</a>
            <a href="{{ url('/videojuegos/plataformas?plataforma=PlayStation') }}">PlayStation</a>
            <a href="{{ url('/videojuegos/plataformas?plataforma=Xbox') }}">Xbox</a>
            <a href="{{ url('/videojuegos/plataformas?plataforma=Nintendo Switch') }}">Nintendo Switch</a>
            <a href="{{ url('/estadisticas') }}">Estadísticas</a>
        </div>

        @yield('content')

    </div>
</body>
</html>
