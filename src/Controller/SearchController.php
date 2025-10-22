<?php

class SearchController
{
    public function handle(): void
    {
        // Pega o termo de busca da URL (ex: /search?term=robot)
        $term = $_GET['term'] ?? '';

        // Se o termo de busca estiver vazio, redireciona para a home
        if (empty($term)) {
            header('Location: /');
            exit();
        }

        // Carrega a conexão e o repositório
        require_once __DIR__ . '/../../config/configDb.php';
        require_once __DIR__ . '/../Repository/ProductRepository.php';

        // Cria o repositório
        $productRepository = new ProductRepository($pdo);
        // Busca os produtos pelo nome
        $productList = $productRepository->searchByName($term);

        // Reutiliza a mesma view da lista de produtos para mostrar os resultados
        require_once __DIR__ . '/../../views/lista-produtos.php';
    }
}