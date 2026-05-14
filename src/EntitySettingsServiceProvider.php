<?php

namespace Poulycroc\EntitySettings;

use Illuminate\Support\ServiceProvider;

class EntitySettingsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }
}
