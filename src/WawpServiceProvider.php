<?php

namespace Wawp\Laravel;

use Illuminate\Support\ServiceProvider;
use Wawp\SDK\WawpClient;

class WawpServiceProvider extends ServiceProvider {
    public function register() {
        $this->mergeConfigFrom(__DIR__.'/../config/wawp.php', 'wawp');

        $this->app->singleton('wawp', function ($app) {
            return new WawpClient(
                config('wawp.instance_id'),
                config('wawp.access_token'),
                config('wawp.base_url', 'https://api.wawp.net/v2/')
            );
        });
    }

    public function boot() {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/wawp.php' => config_path('wawp.php'),
            ], 'wawp-config');
        }
    }
}
