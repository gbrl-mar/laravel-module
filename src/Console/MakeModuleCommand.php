<?php

namespace Lenovo\LaravelModule\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeModuleCommand extends Command
{
    protected $signature = 'make:module {name}';
    protected $description = 'Create custom Laravel module structure';

    public function handle()
    {
        $name = $this->argument('name');
        $basePath = app_path("Modules/$name");

        $folders = [
            'Controllers',
            'Services',
            'Repositories',
            'Dto',
            'Entities',
            'Requests',
            'routes',
        ];

        foreach ($folders as $folder) {
            File::makeDirectory("$basePath/$folder", 0755, true, true);
        }

        File::put("$basePath/routes/api.php", "<?php\n");

        $this->info("Module {$name} created successfully.");
    }
}
