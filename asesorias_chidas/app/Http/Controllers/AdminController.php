<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\AsesoriaEvidence;
use App\Models\AsesoriaFile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    private function authorizeAdmin(Request $request): User
    {
        $user = $request->user();
        if (!$user || $user->role !== User::ROLE_ADMIN) {
            abort(403, 'No autorizado');
        }

        return $user;
    }

    public function users(Request $request)
    {
        $this->authorizeAdmin($request);
        $users = User::orderBy('created_at', 'desc')->get();

        return view('admin.users', [
            'users' => $users,
        ]);
    }

    public function createUser(Request $request)
    {
        $this->authorizeAdmin($request);

        return view('admin.user_form', [
            'user' => null,
        ]);
    }

    public function storeUser(Request $request)
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,docente,alumno',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        return redirect()->route('admin.users')->with('status', 'Usuario creado.');
    }

    public function editUser(Request $request, User $user)
    {
        $this->authorizeAdmin($request);

        return view('admin.user_form', [
            'user' => $user,
        ]);
    }

    public function updateUser(Request $request, User $user)
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'required|in:admin,docente,alumno',
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
        ];

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        return redirect()->route('admin.users')->with('status', 'Usuario actualizado.');
    }

    public function destroyUser(Request $request, User $user)
    {
        $this->authorizeAdmin($request);

        if ($request->user()->id === $user->id) {
            return back()->withErrors(['admin' => 'No puedes eliminar tu propio usuario.']);
        }

        $user->delete();

        return redirect()->route('admin.users')->with('status', 'Usuario eliminado.');
    }

    public function careers(Request $request)
    {
        $this->authorizeAdmin($request);
        $careers = Career::orderBy('name')->get();

        return view('admin.careers', [
            'careers' => $careers,
        ]);
    }

    public function createCareer(Request $request)
    {
        $this->authorizeAdmin($request);

        return view('admin.career_form', [
            'career' => null,
        ]);
    }

    public function storeCareer(Request $request)
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:careers,name',
            'code' => 'nullable|string|max:50|unique:careers,code',
        ]);

        Career::create($data);

        return redirect()->route('admin.careers')->with('status', 'Materia creada.');
    }

    public function editCareer(Request $request, Career $career)
    {
        $this->authorizeAdmin($request);

        return view('admin.career_form', [
            'career' => $career,
        ]);
    }

    public function updateCareer(Request $request, Career $career)
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:careers,name,' . $career->id,
            'code' => 'nullable|string|max:50|unique:careers,code,' . $career->id,
        ]);

        $career->update($data);

        return redirect()->route('admin.careers')->with('status', 'Materia actualizada.');
    }

    public function destroyCareer(Request $request, Career $career)
    {
        $this->authorizeAdmin($request);

        $career->delete();

        return redirect()->route('admin.careers')->with('status', 'Materia eliminada.');
    }

    public function files(Request $request)
    {
        $this->authorizeAdmin($request);

        $studentFiles = AsesoriaFile::with(['asesoria', 'uploader'])
            ->orderByDesc('created_at')
            ->get();

        $teacherEvidences = AsesoriaEvidence::with(['asesoria', 'teacher'])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.files', [
            'studentFiles' => $studentFiles,
            'teacherEvidences' => $teacherEvidences,
        ]);
    }
}
