<?php
session_start();

$controller = $_GET['controller'] ?? 'auth';
$action = $_GET['action'] ?? 'login';

$allowedControllers = ['auth', 'dashboard', 'estudiante', 'curso', 'matricula', 'reporte'];

if (!in_array($controller, $allowedControllers)) {
    $controller = 'auth';
    $action = 'login';
}

if (!isset($_SESSION['user_id']) && $controller !== 'auth') {
    header('Location: index.php?controller=auth&action=login');
    exit;
}

$controllerName = ucfirst($controller) . 'Controller';
$controllerFile = "controllers/{$controllerName}.php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $instance = new $controllerName();
    if (method_exists($instance, $action)) {
        $instance->$action();
    } else {
        die("Acción no encontrada: {$action}");
    }
} else {
    die("Controlador no encontrado: {$controllerName}");
}
