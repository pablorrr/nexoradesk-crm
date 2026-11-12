<?php

namespace App\Support;

class InstallationRequirements
{
    /**
     * Sprawdza wymagania środowiska serwerowego.
     */
    public function check(): array
    {
        $requirements = [];

        // Wersja PHP
        $requirements[] = [
            'name' => 'PHP 8.2 lub nowszy',
            'passed' => PHP_VERSION_ID >= 80200,
            'required' => true,
            'details' => PHP_VERSION,
        ];

        // Wymagane rozszerzenia PHP
        $extensions = [
            'ctype',
            'curl',
            'dom',
            'fileinfo',
            'filter',
            'hash',
            'mbstring',
            'openssl',
            'pcre',
            'PDO',
            'session',
            'tokenizer',
            'xml',
            'pdo_mysql',
        ];

        foreach ($extensions as $extension) {
            $extensionLoaded = extension_loaded($extension);

            $requirements[] = [
                'name' => "Rozszerzenie PHP: {$extension}",
                'passed' => $extensionLoaded,
                'required' => true,
                'details' => $extensionLoaded
                    ? 'Dostępne'
                    : 'Brak rozszerzenia',
            ];
        }

        // Katalogi wymagające możliwości zapisu
        $directories = [
            storage_path(),
            storage_path('framework'),
            storage_path('logs'),
            base_path('bootstrap/cache'),
        ];

        foreach ($directories as $directory) {
            $directoryWritable = is_dir($directory)
                && is_writable($directory);

            $requirements[] = [
                'name' => 'Zapis do katalogu: ' . basename($directory),
                'passed' => $directoryWritable,
                'required' => true,
                'details' => $directoryWritable
                    ? 'Możliwy zapis'
                    : 'Katalog nie istnieje lub brak możliwości zapisu',
            ];
        }

        // Plik .env
        $envPath = base_path('.env');

        $envWritable = file_exists($envPath)
            ? is_writable($envPath)
            : is_writable(base_path());

        $requirements[] = [
            'name' => 'Możliwość zapisu konfiguracji .env',
            'passed' => $envWritable,
            'required' => true,
            'details' => $envWritable
                ? 'Możliwy zapis'
                : 'Brak możliwości zapisu',
        ];

        return $requirements;
    }
}
