<?php

use App\Http\Controllers\ProfileController;
use App\Livewire\AreasManager;
use App\Livewire\HorariosManager;
use App\Livewire\MarcasManager;
use App\Livewire\RelojesManager;
use App\Livewire\ReportesManager;
use App\Livewire\RolesManager;
use App\Livewire\SedesManager;
use App\Livewire\TiposTrabajadorManager;
use App\Livewire\TrabajadoresManager;
use App\Livewire\UsuariosManager;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::view('/dashboard', 'dashboard')->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/sedes', SedesManager::class)->name('sedes.index');
    Route::get('/areas', AreasManager::class)->name('areas.index');
    Route::get('/relojes', RelojesManager::class)->name('relojes.index');

    Route::get('/tipos-trabajador', TiposTrabajadorManager::class)->name('tipos-trabajador.index');
    Route::get('/horarios', HorariosManager::class)->name('horarios.index');

    Route::get('/trabajadores', TrabajadoresManager::class)->name('trabajadores.index');
    Route::get('/marcas', MarcasManager::class)->name('marcas.index');

    Route::get('/reportes', ReportesManager::class)->name('reportes.index');

    Route::get('/usuarios', UsuariosManager::class)->name('usuarios.index');
    Route::get('/roles', RolesManager::class)->name('roles.index');
});

require __DIR__.'/auth.php';
