<?php

namespace App\Http\Controllers;

use App\Models\AsesoriaComment;
use Illuminate\Http\Request;

class AsesoriaCommentController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return back()->withErrors(['auth' => 'Necesitas iniciar sesion para comentar.']);
        }

        $data = $request->validate([
            'asesoria_id' => 'required|exists:asesorias,id',
            'comment' => 'required|string|max:2000',
        ]);

        $asesoria = \App\Models\Asesoria::findOrFail($data['asesoria_id']);
        $canComment = false;
        if ($user->role === \App\Models\User::ROLE_ALUMNO) {
            $canComment = $asesoria->student_id === $user->id;
        } elseif ($user->role === \App\Models\User::ROLE_DOCENTE) {
            if ($asesoria->teacher_id === null) {
                $asesoria->update(['teacher_id' => $user->id]);
            }
            $canComment = $asesoria->teacher_id === $user->id;
        }

        if (!$canComment) {
            return back()->withErrors(['comment' => 'No tienes permiso para comentar en esta asesoria.']);
        }

        AsesoriaComment::create([
            'asesoria_id' => $data['asesoria_id'],
            'user_id' => $user->id,
            'body' => $data['comment'],
        ]);

        if ($user->role === \App\Models\User::ROLE_DOCENTE) {
            return redirect()->route('docentes.panel')->with('status', 'Comentario agregado.');
        }

        return redirect()->route('asesorias.app')->with('status', 'Comentario agregado.');
    }
}
