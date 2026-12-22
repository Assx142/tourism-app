<?php
/**
 * Точка входа (front controller) — MultiTool / Вариант 12. Турагентство
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

spl_autoload_register(function ($class) {
    $dirs = [
        __DIR__ . '/../app/core/',
        __DIR__ . '/../app/models/',
        __DIR__ . '/../app/controllers/',
    ];
    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/../app/helpers/functions.php';

ErrorHandler::init();

session_start();

$router = new Router();
$router->dispatch($_SERVER['REQUEST_URI']);