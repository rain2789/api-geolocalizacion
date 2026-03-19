@extends('layouts.app')

@section('titulo', 'Archivos')

@section('contenido')
<div class="container mt-4">
    <h1 class="h4 mb-3">Archivos subidos</h1>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Archivos de alumnos</div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Asesoria</th>
                                <th>Alumno</th>
                                <th>Archivo</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($studentFiles as $file)
                                <tr>
                                    <td>{{ $file->id }}</td>
                                    <td>#{{ $file->asesoria_id }}</td>
                                    <td>{{ $file->uploader->name ?? 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('asesorias.files.download', $file) }}">
                                            {{ $file->original_name ?? 'Archivo' }}
                                        </a>
                                    </td>
                                    <td>{{ $file->created_at }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Sin archivos.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Evidencias de docentes</div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Asesoria</th>
                                <th>Docente</th>
                                <th>Archivo</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($teacherEvidences as $evidence)
                                <tr>
                                    <td>{{ $evidence->id }}</td>
                                    <td>#{{ $evidence->asesoria_id }}</td>
                                    <td>{{ $evidence->teacher->name ?? 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('asesorias.evidences.download', $evidence) }}">
                                            {{ $evidence->original_name ?? 'Evidencia' }}
                                        </a>
                                    </td>
                                    <td>{{ $evidence->created_at }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Sin evidencias.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
