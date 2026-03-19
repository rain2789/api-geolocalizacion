<?php

namespace App\Http\Controllers;

use App\Models\AsesoriaEvidence;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AsesoriaEvidenceDownloadController extends Controller
{
    public function show(Request $request, AsesoriaEvidence $evidence)
    {
        $user = $request->user();
        if (!$user) {
            abort(403, 'No autorizado');
        }

        $asesoria = $evidence->asesoria;
        $canSee = false;

        if ($user->role === User::ROLE_ADMIN) {
            $canSee = true;
        } elseif ($user->role === User::ROLE_DOCENTE) {
            $canSee = $asesoria && $asesoria->teacher_id === $user->id;
        } elseif ($user->role === User::ROLE_ALUMNO) {
            $canSee = $asesoria && $asesoria->student_id === $user->id;
        }

        if (!$canSee) {
            abort(403, 'No autorizado');
        }

        if (!Storage::disk('local')->exists($evidence->file_path)) {
            abort(404, 'Archivo no encontrado');
        }

        $downloadName = $evidence->original_name ?? basename($evidence->file_path);

        return Storage::disk('local')->download($evidence->file_path, $downloadName);
    }
}
