<?php

namespace App\Support;

use RuntimeException;

class InstallationStatus
{
    /**
     * Ścieżka do pliku potwierdzającego zakończenie instalacji.
     */
    private static function lockPath(): string
    {
        return storage_path('app/installation.lock');
    }

    /**
     * Sprawdza, czy CRM został już zainstalowany.
     */
    public static function isInstalled(): bool
    {
        return is_file(self::lockPath());
    }

    /**
     * Trwale oznacza instalację jako zakończoną.
     */
    public static function markInstalled(): void
    {
        $path = self::lockPath();
        $directory = dirname($path);

        if (!is_dir($directory)) {
            if (!mkdir($directory, 0700, true) && !is_dir($directory)) {
                throw new RuntimeException(
                    'Nie można utworzyć katalogu blokady instalacji.'
                );
            }
        }

        // Tryb "x" uniemożliwia nadpisanie istniejącego pliku.
        $file = fopen($path, 'x');

        if ($file === false) {
            throw new RuntimeException(
                'Instalacja została już zakończona lub nie można utworzyć blokady.'
            );
        }

        try {
            $contents = json_encode([
                'installed_at' => now()->toIso8601String(),
            ], JSON_THROW_ON_ERROR);

            $written = fwrite($file, $contents);

            if ($written !== strlen($contents) || !fflush($file)) {
                throw new RuntimeException(
                    'Nie udało się poprawnie zapisać blokady instalacji.'
                );
            }
        } catch (\Throwable $exception) {
            fclose($file);

            // Usuwamy wyłącznie plik utworzony przez tę operację.
            if (is_file($path)) {
                @unlink($path);
            }

            throw $exception;
        }

        fclose($file);

        @chmod($path, 0600);
    }

    /**
     * Usuwa blokadę, jeśli transakcja tworzenia administratora
     * nie została zatwierdzona.
     */
    public static function removeLock(): void
    {
        $path = self::lockPath();

        if (is_file($path) && !@unlink($path)) {
            throw new RuntimeException(
                'Nie udało się usunąć blokady instalacji.'
            );
        }
    }
}
