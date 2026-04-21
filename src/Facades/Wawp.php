<?php

namespace Wawp\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

class Wawp extends Facade {
    protected static function getFacadeAccessor() {
        return 'wawp';
    }
}
