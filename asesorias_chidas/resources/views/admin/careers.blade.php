@extends('layouts.app')

@section('titulo', 'Materias')

@section('contenido')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Materias</h1>
        <a href="{{ route('admin.careers.create') }}" class="btn btn-primary btn-sm">Agregar materia</a>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Codigo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($careers as $career)
                        <tr>
                            <td>{{ $career->id }}</td>
                            <td>{{ $career->name }}</td>
                            <td>{{ $career->code ?? '-' }}</td>
                            <td class="d-flex gap-2">
                                <a href="{{ route('admin.careers.edit', $career) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form action="{{ route('admin.careers.destroy', $career) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Sin materias registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
