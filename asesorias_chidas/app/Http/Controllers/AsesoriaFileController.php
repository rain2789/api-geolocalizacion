<?php

namespace App\Http\Controllers;

use App\Models\AsesoriaFile;
use App\Models\Asesoria;
use App\Models\User;
use Illuminate\Http\Request;

class AsesoriaFileController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return back()->withErrors(['auth' => 'Necesitas iniciar sesion para subir archivos.']);
        }

        if ($user->role !== User::ROLE_DOCENTE) {
            return back()->withErrors(['role' => 'Solo docentes pueden subir archivos de retroalimentacion.']);
        }

        $data = $request->validate([
            'asesoria_id' => 'required|exists:asesorias,id',
            'file' => 'required|file|max:5120',
        ]);

        $asesoria = Asesoria::findOrFail($data['asesoria_id']);
        if ($asesoria->teacher_id === null) {
            $asesoria->update(['teacher_id' => $user->id]);
        }

        if ($asesoria->teacher_id !== $user->id) {
            return back()->withErrors(['role' => 'No puedes subir archivos a esta asesoria.']);
        }

        $file = $request->file('file');
        $path = $file->store('asesorias/files', 'public');

        AsesoriaFile::create([
            'asesoria_id' => $data['asesoria_id'],
            'uploaded_by' => $user->id,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return redirect()->route('docentes.panel')->with('status', 'Archivo subido.');
    }
}
