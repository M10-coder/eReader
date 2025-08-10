<?php

namespace Modules\Tag\Providers;

use Illuminate\Support\ServiceProvider;

class TagServiceProvider extends ServiceProvider
{

    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__. '/../database/migrations');
        $this->mergeConfigFrom(__DIR__.'/../config/config.php', 'tag');
    }
}
