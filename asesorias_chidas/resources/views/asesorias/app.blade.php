@extends('layouts.app')

@section('titulo', 'Asesorias en Linea')

@section('contenido')
<div class="reddit-container">
    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
        <div>
            <h1 class="mb-1">Foro de Asesorias</h1>
            <p class="text-muted mb-0">Publica solicitudes y conversa con docentes por carrera o tema.</p>
        </div>
        <div class="d-flex gap-2"></div>
    </div>

    @auth
        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
            <div class="btn-group" role="group" aria-label="tabs">
                <a href="{{ route('asesorias.app', ['tab' => 'activas', 'scope' => $scope ?? 'mine']) }}"
                   class="btn btn-sm {{ ($tab ?? 'activas') === 'activas' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Activas
                </a>
                <a href="{{ route('asesorias.app', ['tab' => 'historial', 'scope' => $scope ?? 'mine']) }}"
                   class="btn btn-sm {{ ($tab ?? 'activas') === 'historial' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Historial
                </a>
            </div>
            @if (!empty($isAdmin) && $isAdmin)
                <div class="btn-group" role="group" aria-label="scope">
                    <a href="{{ route('asesorias.app', ['tab' => $tab ?? 'activas', 'scope' => 'mine']) }}"
                       class="btn btn-sm {{ ($scope ?? 'mine') === 'mine' ? 'btn-secondary' : 'btn-outline-secondary' }}">
                        Mis asesorias
                    </a>
                    <a href="{{ route('asesorias.app', ['tab' => $tab ?? 'activas', 'scope' => 'all']) }}"
                       class="btn btn-sm {{ ($scope ?? 'mine') === 'all' ? 'btn-secondary' : 'btn-outline-secondary' }}">
                        Todas
                    </a>
                </div>
            @endif
        </div>
    @endauth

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
                <h2 class="h6 mb-3">Buscar en el foro</h2>
                <form action="#" method="GET" class="row g-2">
                    <input type="hidden" name="tab" value="{{ $tab ?? 'activas' }}">
                    <input type="hidden" name="scope" value="{{ $scope ?? 'mine' }}">
                    <div class="col-md-4">
                        <select name="career_id" class="form-select">
                            <option value="">Carrera</option>
                            @foreach ($careers as $career)
                                <option value="{{ $career->id }}" {{ request('career_id') == $career->id ? 'selected' : '' }}>
                                    {{ $career->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="teacher" class="form-control" placeholder="Docente" value="{{ request('teacher') }}">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="student" class="form-control" placeholder="Alumno" value="{{ request('student') }}">
                    </div>
                    <div class="col-md-4">
                        <select name="mode" class="form-select">
                            <option value="online">En linea</option>
                            <option value="presencial">Presencial</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-outline-primary btn-sm">Buscar</button>
                    </div>
                </form>
            </div>

            <div class="reddit-card mb-3 p-3">
                <h2 class="h6 mb-3">Publicar solicitud (Estudiante)</h2>
                <form action="{{ route('asesorias.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-6">
                            <input type="text" name="topic" class="form-control" placeholder="Tema o materia" required>
                        </div>
                        <div class="col-md-6">
                            <select name="career_id" class="form-select" required>
                                <option value="">Selecciona carrera</option>
                                @foreach ($careers as $career)
                                    <option value="{{ $career->id }}">{{ $career->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="teacher_request" class="form-control" placeholder="Docente (opcional)">
                        </div>
                        <div class="col-md-6">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <input type="date" name="date_request" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <input type="time" name="time_request" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ubicacion</label>
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <a class="btn btn-outline-secondary btn-sm" target="_blank" href="https://maps.google.com/?q=Universidad+Tecnologica+de+Gutierrez+Zamora">
                                    Ver ubicacion UTGZ
                                </a>
                                <span class="text-muted small">Universidad Tecnologica de Gutierrez Zamora</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <input type="file" name="student_file" class="form-control">
                        </div>
                        <div class="col-12">
                            <textarea name="student_notes" class="form-control" rows="2" placeholder="Describe tu duda"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check mb-2">
                                <input class="form-check-input js-confirm-upload" type="checkbox" id="confirm-student">
                                <label class="form-check-label" for="confirm-student">
                                    Confirmo que el archivo es correcto
                                </label>
                            </div>
                            <button type="submit" class="btn btn-reddit btn-sm js-upload-btn" disabled>Publicar</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="reddit-card mb-3 p-0">
                @forelse ($asesorias as $asesoria)
                    <div class="reddit-post border-bottom">
                        <div class="vote-box">
                            <button type="button" class="vote-btn">▲</button>
                            <div>{{ $asesoria->comments_count ?? 0 }}</div>
                            <button type="button" class="vote-btn">▼</button>
                        </div>
                        <div>
                            <div class="post-meta">
                                {{ $asesoria->created_at }}
                                · {{ $asesoria->student->name ?? 'Alumno' }}
                                · <span class="tag">{{ $asesoria->career->name ?? 'Sin carrera' }}</span>
                            </div>
                            <div class="post-title">#{{ $asesoria->id }} {{ $asesoria->topic }}</div>
                            @if ($asesoria->student_notes)
                                <p class="mb-2">{{ $asesoria->student_notes }}</p>
                            @endif
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="tag">Estado: {{ $asesoria->status }}</span>
                                @if ($asesoria->streaming_link)
                                    <a href="{{ $asesoria->streaming_link }}" target="_blank" class="btn btn-sm btn-outline-primary">Streaming</a>
                                @endif
                                @auth
                                    @php
                                        $canDelete = false;
                                        if (auth()->user()->role === \App\Models\User::ROLE_ADMIN) {
                                            $canDelete = true;
                                        } elseif (auth()->user()->role === \App\Models\User::ROLE_DOCENTE) {
                                            $canDelete = auth()->id() === $asesoria->teacher_id;
                                        } elseif (auth()->user()->role === \App\Models\User::ROLE_ALUMNO) {
                                            $canDelete = auth()->id() === $asesoria->student_id;
                                        }
                                    @endphp
                                    @if ($canDelete)
                                        <form action="{{ route('asesorias.destroy', $asesoria) }}" method="POST" onsubmit="return confirm('¿Eliminar esta asesoria?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                            @auth
                                @php
                                    $canSeeStudentFiles = false;
                                    if (auth()->user()->role === \App\Models\User::ROLE_ADMIN) {
                                        $canSeeStudentFiles = true;
                                    } elseif (auth()->user()->role === \App\Models\User::ROLE_DOCENTE) {
                                        $canSeeStudentFiles = auth()->id() === $asesoria->teacher_id;
                                    } elseif (auth()->user()->role === \App\Models\User::ROLE_ALUMNO) {
                                        $canSeeStudentFiles = auth()->id() === $asesoria->student_id;
                                    }
                                @endphp
                                @if ($canSeeStudentFiles)
                                    <div class="mt-2">
                                        <div class="post-meta">Archivos del alumno</div>
                                        @if ($asesoria->files->count() > 0)
                                            <ul class="mb-0">
                                                @foreach ($asesoria->files as $file)
                                                    <li>
                                                        <a href="{{ route('asesorias.files.download', $file) }}">
                                                            {{ $file->original_name ?? 'Archivo' }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <div class="text-muted small">Sin archivos.</div>
                                        @endif
                                    </div>
                                @endif
                            @endauth
                            @auth
                                @php
                                    $canSeeEvidence = false;
                                    if (auth()->user()->role === \App\Models\User::ROLE_ADMIN) {
                                        $canSeeEvidence = true;
                                    } elseif (auth()->user()->role === \App\Models\User::ROLE_DOCENTE) {
                                        $canSeeEvidence = auth()->id() === $asesoria->teacher_id;
                                    } elseif (auth()->user()->role === \App\Models\User::ROLE_ALUMNO) {
                                        $canSeeEvidence = auth()->id() === $asesoria->student_id;
                                    }
                                @endphp
                                @if ($canSeeEvidence)
                                    <div class="mt-2">
                                        <div class="post-meta">Evidencias del docente</div>
                                        @if ($asesoria->evidences->count() > 0)
                                            <ul class="mb-0">
                                                @foreach ($asesoria->evidences as $evidence)
                                                    <li>
                                                        <a href="{{ route('asesorias.evidences.download', $evidence) }}">
                                                            {{ $evidence->original_name ?? 'Evidencia' }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <div class="text-muted small">Sin evidencias.</div>
                                        @endif
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                @empty
                    <div class="p-3 text-muted">Aun no hay asesorias publicadas.</div>
                @endforelse
            </div>
        </div>

        <aside>
            <div class="reddit-card sidebar-card mb-3">
                <div class="sidebar-title">Redes UTGZ</div>
                <div class="d-grid gap-2">
                    <a class="btn btn-reddit btn-sm" target="_blank" href="https://utgz.edu.mx/">Sitio oficial UTGZ</a>
                    <a class="btn btn-outline-primary btn-sm" target="_blank" href="https://www.facebook.com/utgzamora">Facebook</a>
                    <a class="btn btn-outline-secondary btn-sm" target="_blank" href="https://www.instagram.com/utgzamora/?hl=es">Instagram</a>
                    <a class="btn btn-outline-dark btn-sm" target="_blank" href="https://www.tiktok.com/@utgzamora">TikTok</a>
                </div>
            </div>

            <div class="reddit-card sidebar-card">
                <div class="sidebar-title">Comentarios privados</div>
                @auth
                    @forelse ($asesorias as $asesoria)
                        @php
                            $canViewPrivate = false;
                            if (auth()->user()->role === \App\Models\User::ROLE_ALUMNO) {
                                $canViewPrivate = auth()->id() === $asesoria->student_id;
                            } elseif (auth()->user()->role === \App\Models\User::ROLE_DOCENTE) {
                                $canViewPrivate = auth()->id() === $asesoria->teacher_id;
                            }

                            $privateComments = $asesoria->comments->filter(function ($comment) use ($asesoria) {
                                return $comment->user_id === $asesoria->student_id
                                    || $comment->user_id === $asesoria->teacher_id;
                            });
                        @endphp
                        @if ($canViewPrivate)
                            <div class="border rounded p-2 mb-2" style="background:#fff6df;">
                                <div class="post-title">#{{ $asesoria->id }} {{ $asesoria->topic }}</div>
                                <div class="post-meta">
                                    {{ $asesoria->student->name ?? 'Alumno' }}
                                    · {{ $asesoria->career->name ?? 'Sin carrera' }}
                                </div>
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
                                <form class="mt-2" action="{{ route('asesorias.comments.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="asesoria_id" value="{{ $asesoria->id }}">
                                    <textarea name="comment" class="form-control" rows="2" placeholder="Escribe un comentario privado"></textarea>
                                    <button type="submit" class="btn btn-outline-primary btn-sm mt-2 w-100">Comentar</button>
                                </form>
                            </div>
                        @endif
                    @empty
                        <div class="text-muted small">Aun no hay asesorias asignadas.</div>
                    @endforelse
                @else
                    <div class="text-muted small">Inicia sesion para ver y comentar.</div>
                @endauth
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
