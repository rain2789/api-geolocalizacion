<?php

namespace App\Http\Controllers;

use App\Models\Asesoria;
use App\Models\AsesoriaFile;
use App\Models\AsesoriaLink;
use App\Models\Career;
use App\Models\User;
use Illuminate\Http\Request;

class AsesoriaController extends Controller
{
    public function index()
    {
        $user = request()->user();
        if ($user && $user->role === User::ROLE_ADMIN) {
            return redirect()->route('admin.users');
        }

        $tab = request()->query('tab', 'activas');
        $scope = request()->query('scope', 'mine');
        $isAdmin = $user && $user->role === User::ROLE_ADMIN;

        $asesoriasQuery = Asesoria::with(['career', 'student', 'teacher', 'evidences', 'files', 'messages.sender', 'comments.user'])
            ->withCount('comments')
            ->latest();

        if ($user && !($isAdmin && $scope === 'all')) {
            $asesoriasQuery->where(function ($query) use ($user) {
                $query->where('student_id', $user->id)
                    ->orWhere('teacher_id', $user->id);
            });
        } elseif (!$user) {
            $asesoriasQuery->whereRaw('1 = 0');
        }

        $careerId = request()->query('career_id');
        $teacherSearch = trim((string) request()->query('teacher'));
        $studentSearch = trim((string) request()->query('student'));

        if (!empty($careerId)) {
            $asesoriasQuery->where('career_id', $careerId);
        }

        if ($teacherSearch !== '') {
            $asesoriasQuery->whereHas('teacher', function ($query) use ($teacherSearch) {
                $query->where('name', 'like', '%' . $teacherSearch . '%');
            });
        }

        if ($studentSearch !== '') {
            $asesoriasQuery->whereHas('student', function ($query) use ($studentSearch) {
                $query->where('name', 'like', '%' . $studentSearch . '%');
            });
        }

        if ($tab === 'historial') {
            $asesoriasQuery->whereIn('status', ['finalizada', 'cancelada']);
        } else {
            $asesoriasQuery->whereNotIn('status', ['finalizada', 'cancelada']);
        }

        $asesorias = $asesoriasQuery->take(50)->get();

        return view('asesorias.app', [
            'asesorias' => $asesorias,
            'careers' => Career::orderBy('name')->get(),
            'tab' => $tab,
            'scope' => $scope,
            'isAdmin' => $isAdmin,
        ]);
    }

    public function teacherPanel(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('auth.login')
                ->withErrors(['auth' => 'Necesitas iniciar sesion para acceder al panel del docente.']);
        }

        if ($user->role !== User::ROLE_DOCENTE) {
            return redirect()->route('asesorias.app')
                ->withErrors(['role' => 'Solo docentes pueden acceder al panel del docente.']);
        }

        $asesorias = Asesoria::with(['career', 'student', 'teacher', 'evidences', 'files', 'messages.sender', 'comments.user'])
            ->withCount('comments')
            ->where(function ($query) use ($user) {
                $query->where('teacher_id', $user->id)
                    ->orWhereNull('teacher_id');
            })
            ->latest()
            ->take(50)
            ->get();

        return view('docentes.panel', [
            'asesorias' => $asesorias,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return back()->withErrors(['auth' => 'Necesitas iniciar sesion para solicitar una asesoria.']);
        }

        $data = $request->validate([
            'topic' => 'required|string|max:255',
            'career_id' => 'required|exists:careers,id',
            'teacher_request' => 'nullable|string|max:255',
            'date_request' => 'nullable|date',
            'time_request' => 'nullable|date_format:H:i',
            'geo_location' => 'nullable|string|max:255',
            'geo_lat' => 'nullable|numeric',
            'geo_lng' => 'nullable|numeric',
            'student_notes' => 'nullable|string',
            'student_file' => 'nullable|file|max:5120',
        ]);

        $asesoria = Asesoria::create([
            'student_id' => $user->id,
            'career_id' => $data['career_id'],
            'topic' => $data['topic'],
            'scheduled_date' => $data['date_request'] ?? null,
            'scheduled_time' => $data['time_request'] ?? null,
            'geo_label' => $data['geo_location'] ?? null,
            'geo_lat' => $data['geo_lat'] ?? null,
            'geo_lng' => $data['geo_lng'] ?? null,
            'student_notes' => $data['student_notes'] ?? null,
            'status' => 'pendiente',
        ]);

        if ($request->hasFile('student_file')) {
            $file = $request->file('student_file');
            $path = $file->store('asesorias/files');

            AsesoriaFile::create([
                'asesoria_id' => $asesoria->id,
                'uploaded_by' => $user->id,
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        return redirect()->route('asesorias.app')->with('status', 'Solicitud enviada.');
    }

    public function teacherUpdate(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return back()->withErrors(['auth' => 'Necesitas iniciar sesion para actualizar una asesoria.']);
        }

        if ($user->role !== User::ROLE_DOCENTE) {
            return back()->withErrors(['role' => 'Solo docentes pueden actualizar asesorias.']);
        }

        $data = $request->validate([
            'asesoria_id' => 'required|exists:asesorias,id',
            'streaming_link' => 'nullable|url|max:500',
            'teacher_links' => 'nullable|string',
            'teacher_comment' => 'nullable|string',
            'status' => 'nullable|in:pendiente,en_proceso,finalizada,cancelada',
        ]);

        $asesoria = Asesoria::findOrFail($data['asesoria_id']);
        $links = [];

        if (!empty($data['teacher_links'])) {
            $links = collect(preg_split('/\r\n|\r|\n/', $data['teacher_links']))
                ->filter()
                ->map(fn ($link) => trim($link))
                ->values()
                ->all();
        }

        $asesoria->update([
            'teacher_id' => $user->id,
            'streaming_link' => $data['streaming_link'] ?? $asesoria->streaming_link,
            'teacher_links' => $links ?: $asesoria->teacher_links,
            'teacher_notes' => $data['teacher_comment'] ?? $asesoria->teacher_notes,
            'status' => $data['status'] ?? 'en_proceso',
        ]);

        foreach ($links as $url) {
            AsesoriaLink::firstOrCreate([
                'asesoria_id' => $asesoria->id,
                'user_id' => $user->id,
                'url' => $url,
            ], [
                'is_teacher_only' => true,
            ]);
        }

        return redirect()->route('docentes.panel')->with('status', 'Actualizacion del docente guardada.');
    }

    public function destroy(Request $request, Asesoria $asesoria)
    {
        $user = $request->user();
        if (!$user) {
            return back()->withErrors(['auth' => 'Necesitas iniciar sesion para eliminar una asesoria.']);
        }

        $canDelete = false;
        if ($user->role === User::ROLE_ADMIN) {
            $canDelete = true;
        } elseif ($user->role === User::ROLE_ALUMNO) {
            $canDelete = $asesoria->student_id === $user->id;
        } elseif ($user->role === User::ROLE_DOCENTE) {
            $canDelete = $asesoria->teacher_id === $user->id;
        }

        if (!$canDelete) {
            return back()->withErrors(['asesoria' => 'No tienes permiso para eliminar esta asesoria.']);
        }

        $asesoria->delete();

        return redirect()->route('asesorias.app')->with('status', 'Asesoria eliminada.');
    }
}
