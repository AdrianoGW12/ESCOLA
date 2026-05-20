<?php

use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PreMatriculaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardResponsavelController;
use App\Http\Controllers\NovaMatriculaController;
use App\Http\Controllers\PerfilResponsavelController;
use App\Http\Controllers\AvisoController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/prematricula', [PreMatriculaController::class, 'index'])->name('prematricula');

Route::get('/login', [LoginController::class, 'index'])->name('login');

Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');

Route::get('/dashboard-Responsavel', [DashboardResponsavelController::class, 'index'])->name('dashResponsavel');

Route::get('/dashboard-Admin', [DashboardAdminController::class, 'index'])->name('dashAdmin');

Route::get('/Nova-Matricula', [PreMatriculaController::class, 'create'])->name('novamatricula');

Route::post('/Pre-Matricula', [PreMatriculaController::class, 'store'])->name('prematricula.store');

Route::get('/Perfil-Responsável', [PerfilResponsavelController::class, 'index'])->name('perfilresponsavel');

// Route::get('/Perfil-Responsável', [DashboardAdminController::class, 'avisosAdmin'])->name('avisosAdmin');

// Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');

// Route::get('/usuarios/create', [UserController::class, 'create'])->name('usuarios.create');

// Route::get('/usuarios/{id}/destroy', [UserController::class, 'destroy'])->whereNumber('id')->name('usuarios.destroy');

Route::get('/avisos-admin', [AvisoController::class, 'index'])->name('avisos.admin');

Route::post('/avisos', [AvisoController::class, 'store'])->name('avisos.store');

Route::get('/avisos/{id}/destroy', [AvisoController::class, 'destroy'])->name('avisos.destroy');

Route::get('/avisos/{id}/edit', [AvisoController::class, 'edit'])->name('avisos.edit');

Route::put('/avisos/{id}', [AvisoController::class, 'update'])->name('avisos.update');

Route::post('/usuarios/validação', [UserController::class, 'autenticacao'])->name('usuarios.auth');

Route::get('/avisos', [AvisoController::class, 'responsavel'])->name('avisos.responsavel');

Route::post('/logout', [UserController::class, 'logout'])->name('logout');
