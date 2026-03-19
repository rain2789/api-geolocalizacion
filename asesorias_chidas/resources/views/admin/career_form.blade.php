@extends('layouts.app')

@section('titulo', $career ? 'Editar Materia' : 'Agregar Materia')

@section('contenido')
<div class="container mt-4" style="max-width: 600px;">
    <h1 class="h4 mb-3">{{ $career ? 'Editar materia' : 'Agregar materia' }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $career ? route('admin.careers.update', $career) : route('admin.careers.store') }}" method="POST" class="card card-body">
        @csrf
        @if ($career)
            @method('PUT')
        @endif
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $career->name ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Codigo</label>
            <input type="text" name="code" class="form-control" value="{{ old('code', $career->code ?? '') }}">
        </div>
        <button type="submit" class="btn btn-primary w-100">
            {{ $career ? 'Guardar cambios' : 'Crear materia' }}
        </button>
    </form>
</div>
@endsection
