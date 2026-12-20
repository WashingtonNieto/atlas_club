<?php
session_start();

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
require_once __DIR__ . '/../app/helpers/auth.php';

// Obtener y sanitizar la URL solicitada
$url = isset($_GET['url']) ? trim($_GET['url'], '/') : 'home/index';
$urlParts = explode('/', filter_var($url, FILTER_SANITIZE_URL));

// Determinar Controlador, Método y Parámetros
$controllerName = ucfirst(strtolower($urlParts[0] ?? 'home')) . 'Controller';
$methodName     = strtolower($urlParts[1] ?? 'index');
$params         = array_slice($urlParts, 2);

$controllerFile = APP_PATH . '/controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    if (class_exists($controllerName)) {
        $controller = new $controllerName();
        if (method_exists($controller, $methodName)) {
            call_user_func_array([$controller, $methodName], $params);
            exit;
        }
    }
}

// Respuesta 404 limpia si la ruta no existe
http_response_code(404);
echo '<h2>404 - Página no encontrada</h2><a href="' . BASE_URL . '">Volver al inicio</a>';
