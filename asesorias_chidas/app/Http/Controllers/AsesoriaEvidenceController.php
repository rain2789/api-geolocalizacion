<?php

namespace App\Http\Controllers;

use App\Models\AsesoriaEvidence;
use App\Models\User;
use Illuminate\Http\Request;

class AsesoriaEvidenceController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return back()->withErrors(['auth' => 'Necesitas iniciar sesion para subir evidencia.']);
        }

        if ($user->role !== User::ROLE_DOCENTE) {
            return back()->withErrors(['role' => 'Solo docentes pueden subir evidencia.']);
        }

        $data = $request->validate([
            'asesoria_id' => 'required|exists:asesorias,id',
            'evidence_file' => 'required|file|max:5120',
            'evidence_notes' => 'nullable|string',
        ]);

        $file = $request->file('evidence_file');
        $path = $file->store('asesorias/evidencias');

        AsesoriaEvidence::create([
            'asesoria_id' => $data['asesoria_id'],
            'teacher_id' => $user->id,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'notes' => $data['evidence_notes'] ?? null,
        ]);

        return redirect()->route('docentes.panel')->with('status', 'Evidencia guardada.');
    }
}
