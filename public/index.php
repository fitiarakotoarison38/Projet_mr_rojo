<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

Flight::set('flight.views.path', dirname(__DIR__) . '/app/Views');

require dirname(__DIR__) . '/config/routes.php';

Flight::start();
