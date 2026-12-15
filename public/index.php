<?php
// public/index.php

header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

$config = require __DIR__ . '/../config/app.php';
date_default_timezone_set($config['timezone']);

session_set_cookie_params([
    'lifetime' => 60 * 60 * 24 * 14, // 14 hari, bisa disesuaiin
    'path'     => '/',
    'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,     // cookie gak bisa diakses lewat JS, lebih aman
    'samesite' => 'Lax',
]);
session_start();

require __DIR__ . '/../config/autoload.php';

use App\Core\Request;
use App\Core\Router;

$router = new Router();
require __DIR__ . '/../routes/web.php';

$request = new Request();
$router->dispatch($request);
