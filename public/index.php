<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\Session;
use App\Core\Router;

Session::start();

date_default_timezone_set(config('app.timezone'));

$router = new Router();
require dirname(__DIR__) . '/routes/web.php';

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$router->dispatch($uri, $method);
