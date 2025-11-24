<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\SolFichaExamenController;
use App\Http\Controllers\SolicitudesEspecialesController;

// 🔹 Ruta raíz: abre directamente el index de SolFichaExamen
Route::get('/', [SolFichaExamenController::class, 'index'])->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');

    // 🔹 Recurso para SolFichaExamen
    Route::resource('sol_fichas_examens', SolFichaExamenController::class);

    // 🔹 (Si quieres conservar este otro controlador también)
    Route::resource('solicitudes_ex_especiales', SolicitudesEspecialesController::class);
});

require __DIR__.'/auth.php';

