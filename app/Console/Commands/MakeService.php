<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeService extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'make:service {name}';

    /**
     * The console command description.
     */
    protected $description = 'Create a new service class';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = Str::studly($this->argument('name'));

        $directory = app_path('Services');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filePath = $directory . DIRECTORY_SEPARATOR . $name . '.php';

        if (file_exists($filePath)) {
            $this->error("Service [{$name}] already exists.");

            return self::FAILURE;
        }

        $content = <<<PHP
<?php

namespace App\\Services;

class {$name}
{
    //
}

PHP;

        file_put_contents($filePath, $content);

        $this->info("Service [{$name}] created successfully.");

        return self::SUCCESS;
    }
}
