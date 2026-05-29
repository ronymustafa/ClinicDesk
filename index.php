<?php

session_start();

require_once "config/config.php";
require_once "core/Database.php";
require_once "core/helpers.php";
require_once "core/CSRF.php";
require_once "core/Auth.php";

$page = $_GET['page'] ?? 'auth';
$action = $_GET['action'] ?? 'loginForm';

$controllerName = ucfirst($page) . "Controller";
$path = "controllers/$controllerName.php";

if (file_exists($path)) {

    require_once $path;
    $controller = new $controllerName();

    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        echo "Action not found.";
    }

} else {
    echo "Controller not found.";
}