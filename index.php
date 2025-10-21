<?php

// 1. Carrega o arquivo de rotas
require_once __DIR__ . '/routes.php';

// 2. Obtém a URL e o método da requisição
$pathInfo = $_SERVER['PATH_INFO'] ?? '/';
$httpMethod = $_SERVER['REQUEST_METHOD'];

// 3. Monta a chave para encontrar a rota
$key = "$httpMethod|$pathInfo";

// 4. Verifica se a rota existe
if (array_key_exists($key, $routes)) {
    // Obtém o nome da classe do controller
    $controllerClass = $routes[$key];

    // 5. Inclui o arquivo do controller correspondente
    require_once __DIR__ . '/src/Controller/' . $controllerClass . '.php';

    // 6. Cria a instância do controller e o executa
    $controller = new $controllerClass();
    $controller->handle();
} else {
    // 7. Se a rota não for encontrada, exibe um erro 404
    http_response_code(404);
    echo "Página não encontrada";
}