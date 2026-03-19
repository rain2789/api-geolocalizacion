@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
<div class="reddit-container">
    <div class="reddit-card p-4 mb-4">
        <h1 class="mb-2">Carreras UTGZ</h1>
        <p class="text-muted mb-0">Selecciona una carrera para ver asesorias, docentes y alumnos relacionados.</p>
    </div>

    <div class="reddit-card p-3 mb-4">
        <h2 class="h6 mb-3">Buscar en asesorias</h2>
        <form action="{{ route('asesorias.app') }}" method="GET" class="row g-2">
            <input type="hidden" name="tab" value="activas">
            <div class="col-md-4">
                <select name="career_id" class="form-select">
                    <option value="">Carrera</option>
                    @foreach ($careers as $career)
                        <option value="{{ $career->id }}">{{ $career->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="teacher" class="form-control" placeholder="Buscar docente">
            </div>
            <div class="col-md-4">
                <input type="text" name="student" class="form-control" placeholder="Buscar alumno">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-outline-primary btn-sm">Buscar</button>
            </div>
        </form>
    </div>

    @auth
        @include('partials.geocalizacion_section')
    @endauth

    <div class="row g-3">
        @forelse ($careers as $career)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="reddit-card p-3 h-100 text-center">
                    <div class="mb-2 fw-semibold">{{ $career->name }}</div>
                    <a class="btn btn-reddit btn-sm" href="{{ route('asesorias.app', ['career_id' => $career->id]) }}">
                        Ver mas
                    </a>
                </div>
            </div>
        @empty
            <div class="col-12 text-muted">Aun no hay carreras registradas.</div>
        @endforelse
    </div>
</div>
@endsection


