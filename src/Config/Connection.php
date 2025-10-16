<?php

namespace App\Config;

use Iluminate\Database\Capsule\Manager as Capsule;

class Connection
{
    public static function boot()
    {
        $capsule = new Capsule;

        $config = require_once __DIR__ . '/,,/../Database.php';

        $capsule->addConnection($config);

        $capsule->setAsGlobal();

        $capsule->bootEloquent();
    }


}