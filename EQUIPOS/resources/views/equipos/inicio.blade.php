@extends('layouts.app')
@section('titulo', 'Equipos')
@section('contenido')
<h2>Listado de equipos</h2>

<table>
    <thead>
        <tr>
            <th>ID</th><th>Código</th><th>Nombre</th><th>Marca</th>
            <th>Fecha adquisición</th><th>Estado</th><th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($equipos as $equipo)
        <tr>
            <td>{{ $equipo->id }}</td>
            <td>{{ $equipo->codigo }}</td>
            <td>{{ $equipo->nombre }}</td>
            <td>{{ $equipo->marca }}</td>
            <td>{{ $equipo->fecha_adquisicion->format('Y-m-d') }}</td>
            <td>{{ ucfirst($equipo->estado) }}</td>
            <td>
                <a href="#">Editar</a>
                <button type="button" disabled>Eliminar</button>
            </td>
        </tr>
        @empty
        <tr><td colspan="7">No hay equipos registrados.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection