<?php

namespace App\Services;

use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Throwable;

class Uninstaller
{
    /**
     * Tabele należące do CRM i jego instalacji.
     */
    private const TABLES = [
        'activities',
        'tasks',
        'deals',
        'contacts',
        'companies',
        'deal_stages',
        'personal_access_tokens',
        'password_reset_tokens',
        'sessions',
        'cache_locks',
        'cache',
        'failed_jobs',
        'job_batches',
        'jobs',
        'users',
        'migrations',
    ];

    public function uninstall(): void
    {
        $envPath = base_path('.env');
        $tempPath = base_path('.env.uninstall');
        $backupPath = base_path('.env.uninstall.backup');
        $lockPath = storage_path('app/installation.lock');

        /*
         * 1. Kontrola plików instalacji.
         */
        if (!File::exists($lockPath)) {
            throw new RuntimeException(
                'Nie znaleziono blokady instalacji.'
            );
        }

        if (!File::exists($envPath) || !File::isWritable($envPath)) {
            throw new RuntimeException(
                'Plik .env nie istnieje lub nie można go zapisać.'
            );
        }

        if (!File::isWritable(base_path())) {
            throw new RuntimeException(
                'Brak uprawnień do zapisu w katalogu aplikacji.'
            );
        }

        if (!File::isWritable(dirname($lockPath))) {
            throw new RuntimeException(
                'Brak uprawnień do katalogu blokady instalacji.'
            );
        }

        if (File::exists($tempPath) || File::exists($backupPath)) {
            throw new RuntimeException(
                'Znaleziono pozostałości po poprzedniej operacji deinstalacji.'
            );
        }

        /*
         * 2. Kontrola rodzaju bazy danych.
         */
        $connection = DB::connection();
        $driver = $connection->getDriverName();

        if (!in_array($driver, ['mysql', 'mariadb'], true)) {
            throw new RuntimeException(
                'Nieobsługiwany typ bazy danych.'
            );
        }

        /*
         * 3. Kontrola podstawowej struktury CRM.
         */
        if (
            !Schema::hasTable('users') ||
            !Schema::hasTable('migrations') ||
            !DB::table('users')->where('role', 'admin')->exists()
        ) {
            throw new RuntimeException(
                'Nieprawidłowy stan instalacji CRM.'
            );
        }

        $adminsCount = DB::table('users')
            ->where('role', 'admin')
            ->count();

        if ($adminsCount !== 1) {
            throw new RuntimeException(
                'Nieprawidłowa liczba administratorów.'
            );
        }

        /*
         * 4. Kontrola wszystkich tabel bazy.
         *
         * Jeśli istnieje tabela spoza listy CRM,
         * deinstalacja zostaje zablokowana.
         */


        // Pobieramy wyłącznie tabele z aktualnie wybranej bazy CRM.
        $existingTables = DB::select(
            'SELECT TABLE_NAME
     FROM information_schema.TABLES
     WHERE TABLE_SCHEMA = DATABASE()'
        );

        $existingTables = array_map(
            static fn ($table) => $table->TABLE_NAME,
            $existingTables
        );

        $unknownTables = array_diff(
            $existingTables,
            self::TABLES
        );

        if (!empty($unknownTables)) {
            \Log::info('UNINSTALL DEBUG', [
                'existing_tables' => $existingTables,
                'allowed_tables' => self::TABLES,
                'unknown_tables' => array_values($unknownTables),
            ]);
            throw new RuntimeException(
                'Baza zawiera nieznane tabele. Deinstalacja została zablokowana.'
            );
        }

        /*
         * 5. Przygotowanie nowego klucza aplikacji.
         */
        $appKey = 'base64:' . base64_encode(
                Encrypter::generateKey('AES-256-CBC')
            );

        /*
         * 6. Przygotowanie czystego pliku .env.
         *
         * Dane połączenia z poprzednią bazą zostaną usunięte.
         */
        $newEnv = implode(PHP_EOL, [
            'APP_NAME=CRM',
            'APP_ENV=production',
            'APP_KEY=' . $appKey,
            'APP_DEBUG=false',
            'APP_URL=',
            '',
            'DB_CONNECTION=mysql',
            'DB_HOST=127.0.0.1',
            'DB_PORT=3306',
            'DB_DATABASE=',
            'DB_USERNAME=',
            'DB_PASSWORD=',
            '',
            'SESSION_DRIVER=file',
            'SESSION_LIFETIME=120',
            'CACHE_STORE=file',
            'QUEUE_CONNECTION=sync',
            'LOG_CHANNEL=single',
            'LOG_LEVEL=error',
            '',
            'SANCTUM_STATEFUL_DOMAINS=',
            '',
        ]);

        if (File::put($tempPath, $newEnv) === false) {
            throw new RuntimeException(
                'Nie można przygotować nowej konfiguracji.'
            );
        }

        /*
         * 7. Usuwanie tabel CRM.
         *
         * Uwaga: operacje DROP TABLE w MySQL nie są
         * transakcyjne. W przypadku błędu baza może
         * pozostać częściowo wyczyszczona.
         */
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            foreach (self::TABLES as $table) {
                if (Schema::hasTable($table)) {
                    Schema::dropIfExists($table);
                }
            }
        } catch (Throwable $exception) {
            File::delete($tempPath);

            throw new RuntimeException(
                'Nie udało się usunąć wszystkich tabel CRM. Blokada instalacji pozostała aktywna.',
                0,
                $exception
            );
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }

        /*
         * 8. Zabezpieczenie dotychczasowego .env.
         */
        if (!File::move($envPath, $backupPath)) {
            File::delete($tempPath);

            throw new RuntimeException(
                'Nie udało się zabezpieczyć dotychczasowej konfiguracji.'
            );
        }

        /*
         * 9. Przywrócenie czystej konfiguracji.
         */
        if (!File::move($tempPath, $envPath)) {
            File::move($backupPath, $envPath);

            throw new RuntimeException(
                'Nie udało się przywrócić nowej konfiguracji.'
            );
        }

        /*
         * 10. Usunięcie starego pliku konfiguracyjnego.
         */
        File::delete($backupPath);

        /*
         * 11. Usunięcie cache konfiguracji.
         */
        File::delete(
            base_path('bootstrap/cache/config.php')
        );

        /*
         * 12. Usunięcie blokady instalacji.
         *
         * Dopiero teraz instalator może zostać uruchomiony ponownie.
         */
        if (!File::delete($lockPath)) {
            throw new RuntimeException(
                'Konfiguracja została zresetowana, ale nie udało się usunąć blokady instalacji.'
            );
        }
    }
}
