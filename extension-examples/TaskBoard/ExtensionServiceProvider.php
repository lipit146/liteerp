<?php

namespace Extensions\TaskBoard;

use Illuminate\Support\ServiceProvider;

class ExtensionServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->tag(
            \Extensions\TaskBoard\Hooks\AddNavMenu::class,
            'liteerp.hooks'
        );
    }

    public function boot()
    {
        $this->loadRoutesFrom(__DIR__ . '/Routes/web.php');
        $this->loadRoutesFrom(__DIR__ . '/Routes/api.php');
        if (is_dir(__DIR__ . '/lang')) {
            $this->loadTranslationsFrom(__DIR__ . '/lang', 'TaskBoard');
        }
        $this->loadViewsFrom(__DIR__ . '/Resources/views', 'TaskBoard');
    }
}
