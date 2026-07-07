<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Livewire\SedesManager;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/sedes', App\Livewire\SedesManager::class)->name('sedes.index');
    Route::get('/areas', App\Livewire\AreasManager::class)->name('areas.index');
    Route::get('/relojes', App\Livewire\RelojesManager::class)->name('relojes.index');
    
    Route::get('/tipos-trabajador', App\Livewire\TiposTrabajadorManager::class)->name('tipos-trabajador.index');
    Route::get('/horarios', App\Livewire\HorariosManager::class)->name('horarios.index');
    
    Route::get('/trabajadores', App\Livewire\TrabajadoresManager::class)->name('trabajadores.index');
    Route::get('/marcas', App\Livewire\MarcasManager::class)->name('marcas.index');
    
    Route::get('/reportes', App\Livewire\ReportesManager::class)->name('reportes.index');

    Route::get('/usuarios', App\Livewire\UsuariosManager::class)->name('usuarios.index');
    Route::get('/roles', App\Livewire\RolesManager::class)->name('roles.index');
});

require __DIR__.'/auth.php';
