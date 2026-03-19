<?php

namespace App\Http\Controllers;

use App\Models\AsesoriaLink;
use App\Models\User;
use Illuminate\Http\Request;

class AsesoriaLinkController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return back()->withErrors(['auth' => 'Necesitas iniciar sesion para agregar links.']);
        }

        if ($user->role !== User::ROLE_DOCENTE) {
            return back()->withErrors(['role' => 'Solo docentes pueden agregar links exclusivos.']);
        }

        $data = $request->validate([
            'asesoria_id' => 'required|exists:asesorias,id',
            'url' => 'required|url|max:500',
        ]);

        AsesoriaLink::create([
            'asesoria_id' => $data['asesoria_id'],
            'user_id' => $user->id,
            'url' => $data['url'],
            'is_teacher_only' => true,
        ]);

        return redirect()->route('asesorias.app')->with('status', 'Link agregado.');
    }
}
