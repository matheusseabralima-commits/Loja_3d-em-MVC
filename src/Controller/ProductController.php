<?php

class ProductController
{
    public function handle(): void
    {
        // Carrega a conexão do banco de dados (PDO)
        require_once __DIR__ . '/../../config/configDb.php';

        // Carrega o repositório de produtos
        require_once __DIR__ . '/../Repository/ProductRepository.php';

        // Cria uma instância do repositório
        $productRepository = new ProductRepository($pdo);
        // Busca todos os produtos
        $productList = $productRepository->findAll();

        // Carrega a view para exibir a lista de produtos
        require_once __DIR__ . '/../../views/lista-produtos.php';
    }
}