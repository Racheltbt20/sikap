<?php
// public/index.php

declare(strict_types=1);

session_start();

require __DIR__ . '/../config/autoload.php';

use App\Core\Request;
use App\Core\Router;

$router = new Router();
require __DIR__ . '/../routes/web.php'; // file ini mengisi $router yang sudah dibuat di atas

$request = new Request();
$router->dispatch($request);