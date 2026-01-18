<?php

namespace Lenovo\LaravelModule;

use Illuminate\Support\ServiceProvider;
use Lenovo\LaravelModule\Console\MakeModuleCommand;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                MakeModuleCommand::class,
            ]);
        }
    }
}
