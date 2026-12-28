<?php

namespace Tchoblond59\CompteurCycle;

use Illuminate\Support\ServiceProvider;
use LaraHome\Contracts\Plugins\PluginInterface;

final class CompteurCycleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->tag(CompteurCyclePlugin::class, PluginInterface::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/migrations');
        $this->loadRoutesFrom(__DIR__.'/routes.php');
    }
}
