<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\InstallationRequirements;
use App\Support\InstallationStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use PDO;
use PDOException;

class InstallerController extends Controller
{
    /**
     * Wyświetla pierwszy krok instalatora.
     */
    public function index(InstallationRequirements $requirements): View
    {
        if (InstallationStatus::isInstalled()) {
            return view('installer.installed');
        }

        $checks = $requirements->check();

        $canContinue = collect($checks)
            ->where('required', true)
            ->every(fn ($check) => $check['passed']);

        return view('installer.index', [
            'checks' => $checks,
            'canContinue' => $canContinue,
        ]);
    }

    /**
     * Wyświetla drugi krok instalatora.
     */
    public function database(): View
    {
        if (InstallationStatus::isInstalled()) {
            abort(404);
        }

        return view('installer.database');
    }

    /**
     * Sprawdza połączenie z bazą danych MySQL.
     */
    public function testDatabase(Request $request): View
    {
        if (InstallationStatus::isInstalled()) {
            abort(404);
        }

        $request->session()->forget('installer.database');

        $validated = $request->validate([
            'host' => ['required', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'port' => ['required', 'integer', 'min:1', 'max:65535'],
            'database' => ['required', 'string', 'max:64', 'not_regex:/[\r\n]/'],
            'username' => ['required', 'string', 'max:128', 'not_regex:/[\r\n]/'],
            'password' => ['nullable', 'string', 'max:255', 'not_regex:/[\r\n]/'],
        ]);

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $validated['host'],
            $validated['port'],
            $validated['database']
        );

        try {
            $pdo = new PDO(
                $dsn,
                $validated['username'],
                $validated['password'] ?? '',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_TIMEOUT => 5,
                ]
            );

            $pdo = null;

            $encryptedData = Crypt::encryptString(
                json_encode($validated, JSON_THROW_ON_ERROR)
            );

            $request->session()->put(
                'installer.database',
                $encryptedData
            );

            return view('installer.database', [
                'connectionSuccess' => true,
                'connectionError' => null,
                'connectionData' => [
                    'host' => $validated['host'],
                    'port' => $validated['port'],
                    'database' => $validated['database'],
                    'username' => $validated['username'],
                ],
            ]);

        } catch (PDOException $exception) {
            return view('installer.database', [
                'connectionSuccess' => false,
                'connectionError' => 'Nie udało się połączyć z bazą danych. Sprawdź podane dane i upewnij się, że baza danych istnieje.',
                'connectionData' => [
                    'host' => $validated['host'],
                    'port' => $validated['port'],
                    'database' => $validated['database'],
                    'username' => $validated['username'],
                ],
            ]);
        }
    }

    /**
     * Zapisuje konfigurację aplikacji i bazy danych do .env.
     */
    public function saveDatabase(Request $request): RedirectResponse
    {
        if (InstallationStatus::isInstalled()) {
            abort(404);
        }

        $encryptedData = $request->session()->get('installer.database');

        if (!$encryptedData) {
            return redirect()
                ->route('installer.database')
                ->withErrors([
                    'database' => 'Najpierw sprawdź połączenie z bazą danych.',
                ]);
        }

        try {
            $databaseData = json_decode(
                Crypt::decryptString($encryptedData),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (\Throwable $exception) {
            $request->session()->forget('installer.database');

            return redirect()
                ->route('installer.database')
                ->withErrors([
                    'database' => 'Dane połączenia wygasły. Sprawdź połączenie ponownie.',
                ]);
        }

        $envPath = base_path('.env');

        if (!is_file($envPath) || !is_writable($envPath)) {
            return redirect()
                ->route('installer.database')
                ->withErrors([
                    'database' => 'Nie można zapisać konfiguracji. Sprawdź uprawnienia pliku .env.',
                ]);
        }

        $envContent = file_get_contents($envPath);

        if ($envContent === false) {
            return redirect()
                ->route('installer.database')
                ->withErrors([
                    'database' => 'Nie udało się odczytać pliku .env.',
                ]);
        }

        /*
         * Automatyczne wykrywanie adresu aplikacji.
         * Obsługuje również instalację w podkatalogu.
         */
        $appUrl = rtrim(
            $request->getSchemeAndHttpHost() . $request->getBaseUrl(),
            '/'
        );

        /*
         * Ustalanie domeny dla Sanctum.
         * Uwzględnia niestandardowy port.
         */
        $statefulDomain = $request->getHost();
        $port = $request->getPort();

        if (
            ($request->getScheme() === 'http' && $port !== 80) ||
            ($request->getScheme() === 'https' && $port !== 443)
        ) {
            $statefulDomain .= ':' . $port;
        }

        /*
         * Generowanie nowego, unikalnego klucza aplikacji.
         * Używamy szyfru skonfigurowanego w Laravel.
         */
        try {
            $cipher = config('app.cipher', 'AES-256-CBC');

            $appKey = 'base64:' . base64_encode(
                    Encrypter::generateKey($cipher)
                );

        } catch (\Throwable $exception) {
            Log::error('CRM installer APP_KEY generation failed.', [
                'exception' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('installer.database')
                ->withErrors([
                    'database' => 'Nie udało się wygenerować klucza bezpieczeństwa aplikacji.',
                ]);
        }

        /*
         * Konfiguracja produkcyjna CRM.
         */
        $configuration = [
            'APP_NAME' => 'CRM',
            'APP_ENV' => 'production',
            'APP_KEY' => $appKey,
            'APP_DEBUG' => 'false',
            'APP_URL' => $appUrl,

            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $databaseData['host'],
            'DB_PORT' => $databaseData['port'],
            'DB_DATABASE' => $databaseData['database'],
            'DB_USERNAME' => $databaseData['username'],
            'DB_PASSWORD' => $databaseData['password'] ?? '',

            'SANCTUM_STATEFUL_DOMAINS' => $statefulDomain,
        ];

        /*
         * Aktualizacja istniejących zmiennych .env
         * lub dopisanie ich, jeśli jeszcze nie istnieją.
         */
        foreach ($configuration as $key => $value) {
            $value = '"' . addcslashes((string) $value, "\\\"") . '"';

            $line = $key . '=' . $value;

            $pattern = '/^' . preg_quote($key, '/') . '=.*$/m';

            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace_callback(
                    $pattern,
                    fn () => $line,
                    $envContent,
                    1
                );
            } else {
                $envContent .= PHP_EOL . $line;
            }
        }

        /*
         * VITE_API_URL nie jest już potrzebne.
         * Adres API jest ustalany automatycznie przez frontend.
         */
        $envContent = preg_replace(
            '/^VITE_API_URL=.*(?:\R|$)/m',
            '',
            $envContent
        );

        /*
         * Zapis konfiguracji.
         */
        if (file_put_contents($envPath, $envContent, LOCK_EX) === false) {
            return redirect()
                ->route('installer.database')
                ->withErrors([
                    'database' => 'Nie udało się zapisać konfiguracji bazy danych.',
                ]);
        }

        /*
         * Usunięcie starej konfiguracji Laravel.
         * Nowy APP_KEY zostanie załadowany przy kolejnym żądaniu.
         */
        Artisan::call('config:clear');

        $request->session()->forget('installer.database');

        return redirect()->route('installer.migrate');
    }

    /**
     * Wyświetla trzeci krok instalatora.
     */
    public function migrate(): View
    {
        if (InstallationStatus::isInstalled()) {
            abort(404);
        }

        return view('installer.migrate');
    }

    /**
     * Uruchamia migracje bazy danych.
     */
    public function runMigrations(): RedirectResponse
    {
        if (InstallationStatus::isInstalled()) {
            abort(404);
        }

        try {
            $exitCode = Artisan::call('migrate', [
                '--force' => true,
            ]);

            if ($exitCode !== 0) {
                return redirect()
                    ->route('installer.migrate')
                    ->withErrors([
                        'migration' => 'Nie udało się utworzyć struktury bazy danych. Sprawdź konfigurację i uprawnienia użytkownika bazy.',
                    ]);
            }

            return redirect()
                ->route('installer.migrate')
                ->with('migrationSuccess', true);

        } catch (\Throwable $exception) {
            Log::error('CRM installer migration failed.', [
                'exception' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('installer.migrate')
                ->withErrors([
                    'migration' => 'Wystąpił błąd podczas tworzenia struktury bazy danych.',
                ]);
        }
    }

    /**
     * Wyświetla formularz tworzenia Super Admina.
     */
    public function admin(): View
    {
        if (InstallationStatus::isInstalled()) {
            abort(404);
        }

        if (!Schema::hasTable('users') || User::exists()) {
            abort(404);
        }

        return view('installer.admin');
    }

    /**
     * Tworzy pierwsze konto Super Admina i kończy instalację.
     */
    public function createAdmin(Request $request): RedirectResponse
    {
        if (InstallationStatus::isInstalled()) {
            abort(404);
        }

        if (!Schema::hasTable('users') || User::exists()) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        $lockCreated = false;

        try {
            DB::transaction(function () use ($validated, &$lockCreated) {
                $admin = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                ]);

                $admin->forceFill([
                    'role' => 'admin',
                    'manager_id' => null,
                ])->save();

                InstallationStatus::markInstalled();

                $lockCreated = true;
            });

            return redirect('/')->with(
                'installationSuccess',
                'Instalacja CRM została zakończona. Możesz się zalogować.'
            );

        } catch (\Throwable $exception) {
            /*
             * Jeżeli blokada została utworzona, ale transakcja
             * bazy danych nie została zatwierdzona, usuwamy blokadę.
             */
            if ($lockCreated) {
                InstallationStatus::removeLock();
            }

            Log::error('CRM installer admin creation failed.', [
                'exception' => $exception->getMessage(),
            ]);

            return back()
                ->withInput($request->only('name', 'email'))
                ->withErrors([
                    'admin' => 'Nie udało się utworzyć konta administratora. Spróbuj ponownie.',
                ]);
        }
    }
}
