<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\StudentProfile;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = $request->user();
            if ($user && $user->role === User::ROLE_ADMIN) {
                return redirect()->route('admin.users');
            }
            if ($user && $user->role === User::ROLE_DOCENTE) {
                return redirect()->route('docentes.panel');
            }

            return redirect()->route('asesorias.app');
        }

        return back()->withErrors(['email' => 'Credenciales incorrectas.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.login');
    }

    public function showRegisterStudent()
    {
        return view('auth.register_student', [
            'careers' => Career::orderBy('name')->get(),
        ]);
    }

    public function registerStudent(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'career_id' => 'nullable|exists:careers,id',
            'career_name' => 'nullable|string|max:255',
            'enrollment' => 'nullable|string|max:50',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_ALUMNO,
        ]);

        $careerId = $data['career_id'] ?? null;
        if (!$careerId && !empty($data['career_name'])) {
            $career = Career::firstOrCreate(['name' => $data['career_name']]);
            $careerId = $career->id;
        }

        StudentProfile::create([
            'user_id' => $user->id,
            'career_id' => $careerId,
            'enrollment' => $data['enrollment'] ?? null,
        ]);

        Auth::login($user);

        return redirect()->route('asesorias.app')->with('status', 'Registro de alumno completado.');
    }

    public function showRegisterTeacher()
    {
        return view('auth.register_teacher');
    }

    public function registerTeacher(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'specialty' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'default_streaming_link' => 'nullable|url|max:500',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_DOCENTE,
        ]);

        TeacherProfile::create([
            'user_id' => $user->id,
            'specialty' => $data['specialty'] ?? null,
            'bio' => $data['bio'] ?? null,
            'default_streaming_link' => $data['default_streaming_link'] ?? null,
        ]);

        Auth::login($user);

        return redirect()->route('docentes.panel')->with('status', 'Registro de docente completado.');
    }
}
