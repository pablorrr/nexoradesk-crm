<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeRepository extends Command
{
    protected $signature = 'make:repository {name}';

    protected $description = 'Create a new repository class';

    public function handle(): int
    {
        $name = $this->argument('name');

        if (!str_ends_with($name, 'Repository')) {
            $name .= 'Repository';
        }

        $path = app_path('Repositories/' . $name . '.php');

        if (File::exists($path)) {
            $this->error("Repository {$name} already exists.");

            return self::FAILURE;
        }

        File::ensureDirectoryExists(app_path('Repositories'));

        $stub = <<<PHP
<?php

namespace App\Repositories;

class {$name}
{
}

PHP;

        File::put($path, $stub);

        $this->info("Repository {$name} created successfully.");

        return self::SUCCESS;
    }
}
