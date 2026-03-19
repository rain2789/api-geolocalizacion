<?php

namespace App\Http\Controllers;

use App\Models\Asesoria;
use App\Models\AsesoriaMessage;
use App\Models\User;
use Illuminate\Http\Request;

class AsesoriaMessageController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return back()->withErrors(['auth' => 'Necesitas iniciar sesion para enviar mensajes.']);
        }

        $data = $request->validate([
            'asesoria_id' => 'required|exists:asesorias,id',
            'message' => 'required|string|max:2000',
        ]);

        $asesoria = Asesoria::findOrFail($data['asesoria_id']);

        $canChat = false;
        if ($user->role === User::ROLE_ADMIN) {
            $canChat = true;
        } elseif ($user->role === User::ROLE_ALUMNO) {
            $canChat = $asesoria->student_id === $user->id;
        } elseif ($user->role === User::ROLE_DOCENTE) {
            $canChat = $asesoria->teacher_id === $user->id;
        }

        if (!$canChat) {
            return back()->withErrors(['chat' => 'No tienes permiso para chatear en esta asesoria.']);
        }

        AsesoriaMessage::create([
            'asesoria_id' => $asesoria->id,
            'sender_id' => $user->id,
            'body' => $data['message'],
        ]);

        if ($user->role === User::ROLE_DOCENTE) {
            return redirect()->route('docentes.panel')->with('status', 'Mensaje enviado.');
        }

        return redirect()->route('asesorias.app')->with('status', 'Mensaje enviado.');
    }
}
