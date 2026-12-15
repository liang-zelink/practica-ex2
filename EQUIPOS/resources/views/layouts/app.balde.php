<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo', 'Equipos')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .ok { background: #d4edda; padding: 10px; margin-bottom: 15px; }
        .error { color: #b00020; font-size: 14px; }
        .campo { margin-bottom: 12px; }
        input, select { padding: 6px; width: 300px; }
        nav { display: flex; justify-content: space-between; margin-bottom: 20px; }
    </style>
</head>
<body>
    @auth
    <nav>
        <strong>Gestión de equipos</strong>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </nav>
    @endauth

    @if (session('exito'))
        <div class="ok">{{ session('exito') }}</div>
    @endif

    @yield('contenido')
</body>
</html>