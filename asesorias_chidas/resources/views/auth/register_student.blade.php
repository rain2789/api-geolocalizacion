@extends('layouts.app')

@section('titulo', 'Registro Alumno')

@section('contenido')
<div class="container mt-4" style="max-width: 720px;">
    <h1 class="h4 mb-3">Registro de Alumno</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('auth.register.student.submit') }}" method="POST" class="card card-body">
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
                <label class="form-label">Carrera (seleccionar)</label>
                <select name="career_id" class="form-select">
                    <option value="">Selecciona una carrera</option>
                    @foreach ($careers as $career)
                        <option value="{{ $career->id }}">{{ $career->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Carrera (escribir)</label>
                <input type="text" name="career_name" class="form-control" placeholder="Si no aparece en la lista">
            </div>
            <div class="col-md-6">
                <label class="form-label">Matricula</label>
                <input type="text" name="enrollment" class="form-control">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary w-100">Crear cuenta</button>
            </div>
        </div>
    </form>
</div>
@endsection
