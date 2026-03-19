<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AsesoriaController;
use App\Http\Controllers\AsesoriaCommentController;
use App\Http\Controllers\AsesoriaFileController;
use App\Http\Controllers\AsesoriaLinkController;
use App\Http\Controllers\AsesoriaEvidenceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AsesoriaEvidenceDownloadController;
use App\Http\Controllers\AsesoriaFileDownloadController;
use App\Http\Controllers\AsesoriaMessageController;
use App\Models\Career;

Route::get('/', function () {
    return view('inicio', [
        'careers' => Career::orderBy('name')->get(),
    ]);
});


Route::get('/ver', function () {
    return view('vistas/inicio');
});

Route::get('/geocalizacion', function () {
    return view('geocalizacion');
})->name('geocalizacion');

Route::get('/asesorias', [AsesoriaController::class, 'index'])->name('asesorias.app');
Route::get('/docentes/panel', [AsesoriaController::class, 'teacherPanel'])->name('docentes.panel');
Route::post('/asesorias', [AsesoriaController::class, 'store'])->name('asesorias.store');
Route::delete('/asesorias/{asesoria}', [AsesoriaController::class, 'destroy'])->name('asesorias.destroy');
Route::post('/asesorias/teacher', [AsesoriaController::class, 'teacherUpdate'])->name('asesorias.teacher');
Route::post('/asesorias/comments', [AsesoriaCommentController::class, 'store'])->name('asesorias.comments.store');
Route::post('/asesorias/files', [AsesoriaFileController::class, 'store'])->name('asesorias.files.store');
Route::get('/asesorias/files/{file}/download', [AsesoriaFileDownloadController::class, 'show'])
    ->name('asesorias.files.download');
Route::post('/asesorias/links', [AsesoriaLinkController::class, 'store'])->name('asesorias.links.store');
Route::post('/asesorias/evidences', [AsesoriaEvidenceController::class, 'store'])->name('asesorias.evidences.store');
Route::post('/asesorias/messages', [AsesoriaMessageController::class, 'store'])->name('asesorias.messages.store');
Route::get('/asesorias/evidences/{evidence}/download', [AsesoriaEvidenceDownloadController::class, 'show'])
    ->name('asesorias.evidences.download');

Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

Route::get('/registro/alumno', [AuthController::class, 'showRegisterStudent'])->name('auth.register.student');
Route::post('/registro/alumno', [AuthController::class, 'registerStudent'])->name('auth.register.student.submit');
Route::get('/registro/docente', [AuthController::class, 'showRegisterTeacher'])->name('auth.register.teacher');
Route::post('/registro/docente', [AuthController::class, 'registerTeacher'])->name('auth.register.teacher.submit');

Route::get('/admin/usuarios', [AdminController::class, 'users'])->name('admin.users');
Route::get('/admin/usuarios/crear', [AdminController::class, 'createUser'])->name('admin.users.create');
Route::post('/admin/usuarios', [AdminController::class, 'storeUser'])->name('admin.users.store');
Route::get('/admin/usuarios/{user}/editar', [AdminController::class, 'editUser'])->name('admin.users.edit');
Route::put('/admin/usuarios/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
Route::delete('/admin/usuarios/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');

Route::get('/admin/materias', [AdminController::class, 'careers'])->name('admin.careers');
Route::get('/admin/materias/crear', [AdminController::class, 'createCareer'])->name('admin.careers.create');
Route::post('/admin/materias', [AdminController::class, 'storeCareer'])->name('admin.careers.store');
Route::get('/admin/materias/{career}/editar', [AdminController::class, 'editCareer'])->name('admin.careers.edit');
Route::put('/admin/materias/{career}', [AdminController::class, 'updateCareer'])->name('admin.careers.update');
Route::delete('/admin/materias/{career}', [AdminController::class, 'destroyCareer'])->name('admin.careers.destroy');
Route::get('/admin/archivos', [AdminController::class, 'files'])->name('admin.files');


Route::get('/mostrar',[UsuarioController::class,'index'])->name('mostrar');

Route::post('/guardar',[UsuarioController::class,'store'])->name('guardar');

// Rutas para categorías
Route::resource('categories', CategoryController::class);
