<?php
// public/index.php

declare(strict_types=1);

$config = require __DIR__ . '/../config/app.php';
date_default_timezone_set($config['timezone']);

session_start();

require __DIR__ . '/../config/autoload.php';

use App\Core\Request;
use App\Core\Router;

$router = new Router();
require __DIR__ . '/../routes/web.php';

$request = new Request();
$router->dispatch($request);