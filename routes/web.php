<?php

use App\Livewire\Admin;
<<<<<<< HEAD
use Faker\Factory;
=======
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

<<<<<<< HEAD
// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

=======
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
// admin
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', Admin\Dashboard::class)->name('dashboard');
    Route::prefix('perusahaan')->name('perusahaan.')->group(function () {
        Route::get('/', Admin\Perusahaan\Index::class)->name('index');
        Route::get('/create', Admin\Perusahaan\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Perusahaan\Edit::class)->name('edit');
    });

    Route::middleware('perusahaan.konteks')->group(function () {
        Route::prefix('departement')->name('departement.')->group(function () {
            Route::get('/', Admin\Departement\Index::class)->name('index');
            Route::get('/create', Admin\Departement\Create::class)->name('create');
            Route::get('/{id}/edit', Admin\Departement\Edit::class)->name('edit');
        });

        Route::prefix('jabatan')->name('jabatan.')->group(function () {
            Route::get('/', Admin\Jabatan\Index::class)->name('index');
            Route::get('/create', Admin\Jabatan\Create::class)->name('create');
            Route::get('/{id}/edit', Admin\Jabatan\Edit::class)->name('edit');
        });

        Route::prefix('karyawan')->name('karyawan.')->group(function () {
            Route::get('/', Admin\Karyawan\Index::class)->name('index');
            Route::get('/create', Admin\Karyawan\Create::class)->name('create');
            Route::get('/{id}/edit', Admin\Karyawan\Edit::class)->name('edit');
        });

        Route::prefix('kontrak')->name('kontrak.')->group(function () {
            Route::get('/', Admin\Kontrak\Index::class)->name('index');
            Route::get('/create', Admin\Kontrak\Create::class)->name('create');
            Route::get('/{id}/edit', Admin\Kontrak\Edit::class)->name('edit');
        });

        Route::prefix('payroll')->name('payroll.')->group(function () {
            Route::get('/', Admin\Payroll\Index::class)->name('index');
            Route::get('/{id}/show', Admin\Payroll\Show::class)->name('show');
        });
        Route::prefix('pembayaran')->name('pembayaran.')->group(function () {
            Route::get('/', Admin\Pembayaran\Index::class)->name('index');
            Route::get('/{id}/show', Admin\Pembayaran\Index::class)->name('show');
        });
<<<<<<< HEAD
    });  
=======
    });
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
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
});
