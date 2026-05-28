<?php
session_start();

define('BASE_PATH', dirname(__DIR__));

$controller = $_GET['controller'] ?? 'auth';
$action = $_GET['action'] ?? 'showLogin';
$id = $_GET['id'] ?? null;

$controllerMap = [
    'auth' => 'AuthController',
    'usuario' => 'UsuarioController'
];

if (!isset($controllerMap[$controller])) {
    die('Controlador no encontrado');
}

$controllerClass = $controllerMap[$controller];
$controllerFile = BASE_PATH . '/controllers/' . $controllerClass . '.php';

if (!file_exists($controllerFile)) {
    die('Archivo de controlador no existe');
}

require_once $controllerFile;
$controllerInstance = new $controllerClass();

if ($id !== null && method_exists($controllerInstance, $action)) {
    $controllerInstance->$action($id);
} elseif (method_exists($controllerInstance, $action)) {
    $controllerInstance->$action();
} else {
    die('Acción no encontrada');
}
?>