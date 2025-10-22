<?php


require_once __DIR__ . '/routes.php';


$pathInfo = $_SERVER['PATH_INFO'] ?? '/';
$httpMethod = $_SERVER['REQUEST_METHOD'];


$key = "$httpMethod|$pathInfo";

if (array_key_exists($key, $routes)) {
   
    $controllerClass = $routes[$key];
    
    require_once __DIR__ . '/src/Controller/' . $controllerClass . '.php';
    $controller = new $controllerClass();
    $controller->handle();
} else {
    http_response_code(404);
    echo "Página não encontrada";
}