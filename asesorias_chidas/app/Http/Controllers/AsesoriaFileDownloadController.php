<?php

namespace App\Http\Controllers;

use App\Models\AsesoriaFile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AsesoriaFileDownloadController extends Controller
{
    public function show(Request $request, AsesoriaFile $file)
    {
        $user = $request->user();
        if (!$user) {
            abort(403, 'No autorizado');
        }

        $asesoria = $file->asesoria;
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

        if (!Storage::disk('local')->exists($file->file_path)) {
            abort(404, 'Archivo no encontrado');
        }

        $downloadName = $file->original_name ?? basename($file->file_path);

        return Storage::disk('local')->download($file->file_path, $downloadName);
    }
}
