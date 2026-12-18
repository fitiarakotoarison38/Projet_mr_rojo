<?php

declare(strict_types=1);

use App\Controller\HomeController;

Flight::route('GET /', function (): void {
    (new HomeController())->index();
});
