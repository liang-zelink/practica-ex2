@extends('layouts.app')
@section('titulo', 'Iniciar sesión')
@section('contenido')
<h2>Iniciar sesión</h2>
<form action="{{ route('login.post') }}" method="POST">
    @csrf
    <div class="campo">
        <label>Usuario</label><br>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="campo">
        <label>Contraseña</label><br>
        <input type="password" name="password">
        @error('password') <div class="error">{{ $message }}</div> @enderror
    </div>
    <button type="submit">Ingresar</button>
</form>
@endsection