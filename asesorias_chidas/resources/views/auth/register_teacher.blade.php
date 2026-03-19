@extends('layouts.app')

@section('titulo', 'Registro Docente')

@section('contenido')
<div class="container mt-4" style="max-width: 720px;">
    <h1 class="h4 mb-3">Registro de Docente</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('auth.register.teacher.submit') }}" method="POST" class="card card-body">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombre completo</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Correo</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Contrasena</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirmar contrasena</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Especialidad</label>
                <input type="text" name="specialty" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Link de streaming por defecto</label>
                <input type="url" name="default_streaming_link" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Bio</label>
                <textarea name="bio" class="form-control" rows="3"></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-secondary w-100">Crear cuenta</button>
            </div>
        </div>
    </form>
</div>
@endsection
