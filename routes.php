<?php

// Array de rotas mapeando a URL para o NOME DA CLASSE do controller
$routes = [
    // Rota principal para listar os produtos
    'GET|/' => 'ProductController',
    
    // Nova rota para a pesquisa
    'GET|/search' => 'SearchController',

    // --- Rotas para o futuro ---
    // 'GET|/novo-produto' => 'ProductFormController',
    // 'POST|/novo-produto' => 'NewProductController',
    // 'GET|/editar-produto' => 'ProductFormController',
    // 'POST|/editar-produto' => 'EditProductController',
    // 'GET|/remover-produto' => 'RemoveProductController',
];