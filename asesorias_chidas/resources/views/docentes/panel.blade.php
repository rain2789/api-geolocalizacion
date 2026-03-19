@extends('layouts.app')

@section('titulo', 'Panel Docente')

@section('contenido')
<div class="reddit-container">
    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
        <div>
            <h1 class="mb-1">Panel del Docente</h1>
            <p class="text-muted mb-0">Administra tus asesorias, mensajes y evidencias.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('asesorias.app') }}" class="btn btn-outline-secondary">Volver al foro</a>
        </div>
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

    <div class="reddit-feed">
        <div>
            <div class="reddit-card mb-3 p-3">
                <div class="sidebar-title">Panel del Docente</div>
                <form action="{{ route('asesorias.teacher') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Asesoria</label>
                        <select name="asesoria_id" class="form-select" required>
                            <option value="">Selecciona una asesoria</option>
                            @foreach ($asesorias as $asesoria)
                                <option value="{{ $asesoria->id }}">
                                    #{{ $asesoria->id }} - {{ $asesoria->topic }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Link de streaming</label>
                        <input type="url" name="streaming_link" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Links externos</label>
                        <textarea name="teacher_links" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Comentario</label>
                        <textarea name="teacher_comment" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Estado</label>
                        <select name="status" class="form-select">
                            <option value="">Sin cambio</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="en_proceso">En proceso</option>
                            <option value="finalizada">Finalizada</option>
                            <option value="cancelada">Cancelada</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-outline-secondary btn-sm w-100">Actualizar</button>
                </form>
            </div>

            <div class="reddit-card mb-3 p-3">
                <div class="sidebar-title">Comentarios de alumnos</div>
                @forelse ($asesorias as $asesoria)
                    <div class="border rounded p-2 mb-2" style="background:#fff6df;">
                        <div class="post-title">#{{ $asesoria->id }} {{ $asesoria->topic }}</div>
                        <div class="post-meta">
                            {{ $asesoria->student->name ?? 'Alumno' }}
                            · {{ $asesoria->career->name ?? 'Sin carrera' }}
                        </div>
                        @php
                            $privateComments = $asesoria->comments->filter(function ($comment) use ($asesoria) {
                                return $comment->user_id === $asesoria->student_id
                                    || $comment->user_id === $asesoria->teacher_id;
                            });
                        @endphp
                        @if ($privateComments->count() > 0)
                            <div class="mt-2 d-flex flex-column gap-2">
                                @foreach ($privateComments as $comment)
                                    <div>
                                        <strong>{{ $comment->user->name ?? 'Usuario' }}</strong>
                                        <span class="post-meta">
                                            · {{ $comment->created_at->format('d/m/Y H:i') }}
                                        </span>
                                        <div>{{ $comment->body }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-muted small mt-2">Aun no hay comentarios.</div>
                        @endif
                    </div>
                @empty
                    <div class="text-muted small">Aun no hay asesorias asignadas.</div>
                @endforelse
            </div>

            <div class="reddit-card sidebar-card mb-3">
                <div class="sidebar-title">Mensajes privados</div>
                <form action="{{ route('asesorias.messages.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Asesoria</label>
                        <select name="asesoria_id" class="form-select" required>
                            <option value="">Selecciona una asesoria</option>
                            @foreach ($asesorias as $asesoria)
                                <option value="{{ $asesoria->id }}">
                                    #{{ $asesoria->id }} - {{ $asesoria->topic }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <textarea name="message" class="form-control" rows="2" placeholder="Escribe tu mensaje"></textarea>
                    </div>
                    <button type="submit" class="btn btn-outline-primary btn-sm w-100">Enviar mensaje</button>
                </form>
            </div>
        </div>

        <aside>
            <div class="reddit-card sidebar-card mb-3">
                <div class="sidebar-title">Subir archivo al alumno</div>
                <form action="{{ route('asesorias.files.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Asesoria</label>
                        <select name="asesoria_id" class="form-select" required>
                            <option value="">Selecciona una asesoria</option>
                            @foreach ($asesorias as $asesoria)
                                <option value="{{ $asesoria->id }}">
                                    #{{ $asesoria->id }} - {{ $asesoria->topic }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <input type="file" name="file" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-outline-secondary btn-sm w-100">Subir archivo</button>
                </form>
            </div>

            <div class="reddit-card sidebar-card mb-3">
                <div class="sidebar-title">Evidencias</div>
                <form action="{{ route('asesorias.evidences.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Asesoria</label>
                        <select name="asesoria_id" class="form-select" required>
                            <option value="">Selecciona una asesoria</option>
                            @foreach ($asesorias as $asesoria)
                                <option value="{{ $asesoria->id }}">
                                    #{{ $asesoria->id }} - {{ $asesoria->topic }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <input type="file" name="evidence_file" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <textarea name="evidence_notes" class="form-control" rows="2" placeholder="Notas"></textarea>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input js-confirm-upload" type="checkbox" id="confirm-evidence">
                        <label class="form-check-label" for="confirm-evidence">
                            Confirmo que el archivo es correcto
                        </label>
                    </div>
                    <button type="submit" class="btn btn-outline-secondary btn-sm w-100 js-upload-btn" disabled>Subir evidencia</button>
                </form>
            </div>

            <div class="reddit-card sidebar-card">
                <div class="sidebar-title">Tus asesorias</div>
                @if ($asesorias->count() > 0)
                    <ul class="mb-0">
                        @foreach ($asesorias as $asesoria)
                            <li class="mb-2">
                                <div class="post-title">#{{ $asesoria->id }} {{ $asesoria->topic }}</div>
                                <div class="post-meta">
                                    {{ $asesoria->career->name ?? 'Sin carrera' }}
                                    · {{ $asesoria->student->name ?? 'Alumno' }}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-muted small">Aun no tienes asesorias asignadas.</div>
                @endif
            </div>
        </aside>
    </div>
</div>

<script>
    document.querySelectorAll('.js-confirm-upload').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            var form = checkbox.closest('form');
            if (!form) return;
            var button = form.querySelector('.js-upload-btn');
            if (!button) return;
            button.disabled = !checkbox.checked;
        });
    });
</script>
@endsection
