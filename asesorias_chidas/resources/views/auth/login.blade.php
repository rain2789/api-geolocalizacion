@extends('layouts.app')

@section('titulo', 'Iniciar Sesion')

@section('contenido')
<div class="container mt-4" style="max-width: 520px;">
    <h1 class="h4 mb-3">Iniciar sesion</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('auth.login.submit') }}" method="POST" class="card card-body">
        @csrf
        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Contrasena</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Entrar</button>
        <div class="text-center mt-3">
            <a href="{{ route('auth.register.student') }}">Registro alumno</a>
            <span class="text-muted mx-2">|</span>
            <a href="{{ route('auth.register.teacher') }}">Registro docente</a>
        </div>
    </form>
</div>
@endsection
