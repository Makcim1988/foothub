<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

spl_autoload_register(function ($class) {
    $path = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
    if(file_exists($path)) {
        require_once $path;
    } else {
        echo 'Не получилось ничего';
    }
});

$app = new \Core\App();

