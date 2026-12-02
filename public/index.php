<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
require ROOT . '/app/core/bootstrap.php';

(new App\Core\Router())->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
