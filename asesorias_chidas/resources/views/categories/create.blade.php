@extends('layouts.app')

@section('contenido')
<div class="container mt-4">
    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-4">
        <div>
            <h1 class="mb-1">Asesorias en Linea</h1>
            <p class="text-muted mb-0">Plataforma para alumnos y docentes con busqueda por carrera o docente.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary">Registro Alumno</button>
            <button type="button" class="btn btn-outline-secondary">Registro Docente</button>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h2 class="h5 mb-3">Buscar Asesoria</h2>
            <form action="#" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Carrera</label>
                    <input type="text" name="career" class="form-control" placeholder="Ej. Ingenieria en Sistemas">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Docente</label>
                    <input type="text" name="teacher" class="form-control" placeholder="Nombre del docente">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Modalidad</label>
                    <select name="mode" class="form-select">
                        <option value="online">En linea</option>
                        <option value="presencial">Presencial</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Buscar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Solicitar Asesoria</h2>
                    <form action="#" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Tema o materia</label>
                            <input type="text" name="topic" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Carrera</label>
                            <input type="text" name="career_request" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Docente (opcional)</label>
                            <input type="text" name="teacher_request" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fecha y hora preferida</label>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <input type="date" name="date_request" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <input type="time" name="time_request" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ubicacion (geolocalizacion)</label>
                            <div class="input-group">
                                <input type="text" name="geo_location" class="form-control" placeholder="Detectar ubicacion">
                                <button type="button" class="btn btn-outline-secondary">Usar GPS</button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notas del alumno</label>
                            <textarea name="student_notes" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Adjuntar archivo</label>
                            <input type="file" name="student_file" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary">Enviar Solicitud</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Panel del Docente</h2>
                    <form action="#" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Link de streaming</label>
                            <input type="url" name="streaming_link" class="form-control" placeholder="Link exclusivo del docente">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Links externos (solo docente)</label>
                            <textarea name="teacher_links" class="form-control" rows="2" placeholder="Un link por linea"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Evidencia de asesoria</label>
                            <input type="file" name="teacher_evidence" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Comentario del docente</label>
                            <textarea name="teacher_comment" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-secondary">Guardar Evidencia</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <h2 class="h5 mb-3">Comentarios</h2>
            <form action="#" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Escribe un comentario</label>
                    <textarea name="comment" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-outline-primary">Comentar</button>
            </form>
        </div>
    </div>
</div>
@endsection


