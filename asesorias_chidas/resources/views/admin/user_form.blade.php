@extends('layouts.app')

@section('titulo', $user ? 'Editar Usuario' : 'Agregar Usuario')

@section('contenido')
<div class="container mt-4" style="max-width: 720px;">
    <h1 class="h4 mb-3">{{ $user ? 'Editar usuario' : 'Agregar usuario' }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $user ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" class="card card-body">
        @csrf
        @if ($user)
            @method('PUT')
        @endif
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombre</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Correo</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Contrasena</label>
                <input type="password" name="password" class="form-control" {{ $user ? '' : 'required' }}>
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirmar contrasena</label>
                <input type="password" name="password_confirmation" class="form-control" {{ $user ? '' : 'required' }}>
            </div>
            <div class="col-md-6">
                <label class="form-label">Rol</label>
                <select name="role" class="form-select" required>
                    @php $role = old('role', $user->role ?? 'alumno'); @endphp
                    <option value="alumno" {{ $role === 'alumno' ? 'selected' : '' }}>Alumno</option>
                    <option value="docente" {{ $role === 'docente' ? 'selected' : '' }}>Docente</option>
                    <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary w-100">
                    {{ $user ? 'Guardar cambios' : 'Crear usuario' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
