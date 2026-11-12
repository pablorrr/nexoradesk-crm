<?php

use App\Http\Controllers\InstallerController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// Instalator CRM – pierwszy krok
Route::get('/install.php', [InstallerController::class, 'index'])
    ->withoutMiddleware([
        StartSession::class,
        ShareErrorsFromSession::class,
        ValidateCsrfToken::class,
    ])
    ->name('installer.index');

// Instalator CRM – drugi krok
Route::get('/install/database', [InstallerController::class, 'database'])
    ->name('installer.database');

// Test połączenia z bazą danych
Route::post('/install/database', [InstallerController::class, 'testDatabase'])
    ->name('installer.database.test');

// Zapis konfiguracji bazy danych
Route::post('/install/database/save', [InstallerController::class, 'saveDatabase'])
    ->name('installer.database.save');

// Instalator CRM – trzeci krok
Route::get('/install/migrate', [InstallerController::class, 'migrate'])
    ->name('installer.migrate');

// Uruchomienie migracji
Route::post('/install/migrate', [InstallerController::class, 'runMigrations'])
    ->name('installer.migrate.run');

// Instalator CRM – czwarty krok
Route::get('/install/admin', [InstallerController::class, 'admin'])
    ->name('installer.admin');

// Utworzenie konta Super Admina
Route::post('/install/admin', [InstallerController::class, 'createAdmin'])
    ->name('installer.admin.create');

// Główna aplikacja Vue
Route::get('/', function () {
    return view('app');
});

// Vue Router
Route::get('/{any}', function () {
    return view('app');
})->where('any', '^(?!api).*$');
