<?php

// Array de rotas mapeando a URL para o NOME DA CLASSE do controller
$routes = [
    // Rota principal para listar os produtos
    'GET|/' => 'ProductController',

    // --- Rotas para o futuro ---
    // 'GET|/novo-produto' => 'ProductFormController',   // Mostra o formulário de novo produto
    // 'POST|/novo-produto' => 'NewProductController',   // Salva o novo produto
    
    // 'GET|/editar-produto' => 'ProductFormController', // Mostra o formulário de edição
    // 'POST|/editar-produto' => 'EditProductController',// Salva a edição
    
    // 'GET|/remover-produto' => 'RemoveProductController', // Remove o produto
];