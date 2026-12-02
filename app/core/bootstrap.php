<?php
declare(strict_types=1);

define('APP', ROOT . '/app');
define('VIEWS', APP . '/views');
$GLOBALS['config'] = require ROOT . '/config/config.php';
date_default_timezone_set($GLOBALS['config']['app']['timezone']);
ini_set('display_errors', $GLOBALS['config']['app']['debug'] ? '1' : '0');

spl_autoload_register(function (string $class): void {
    if (!str_starts_with($class, 'App\\')) return;
    $parts = explode('\\', substr($class, 4));
    $name = array_pop($parts);
    $file = APP . '/' . strtolower(implode('/', $parts)) . '/' . $name . '.php';
    if (is_file($file)) require $file;
});

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
require APP . '/core/helpers.php';
