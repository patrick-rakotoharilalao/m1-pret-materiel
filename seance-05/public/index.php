<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

use App\Core\Request;
use App\Core\Router;

session_start();

// $routeur = new Router(require RACINE . '/config/routes.php');
// $routeur->repartir(new Request());

Flight::set('flight.views.path', RACINE . '/app/Views');

require RACINE . '/config/routes.php';

Flight::app();
