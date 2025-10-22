<?php

// Carrega a classe do nosso Modelo
require_once __DIR__ . '/../Modelo/Product.php';

class ProductRepository
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * @return Product[]
     */
    public function findAll(): array
    {
        $sql = 'SELECT * FROM produtos;';
        $statement = $this->pdo->query($sql);
        $productDataList = $statement->fetchAll(PDO::FETCH_ASSOC);

        // Transforma cada array de dados num objeto Product
        return $this->hydrateProductList($productDataList);
    }

    /**
     * Novo método para buscar produtos pelo nome
     * @return Product[]
     */
    public function searchByName(string $term): array
    {
        // Usamos LIKE para buscar por parte do nome
        $sql = 'SELECT * FROM produtos WHERE nome LIKE ?;';
        $statement = $this->pdo->prepare($sql);
        
        // O '%' é um coringa do SQL
        $statement->execute(["%$term%"]);
        
        $productDataList = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $this->hydrateProductList($productDataList);
    }

    /**
     * Função auxiliar para converter arrays em objetos Product
     * @return Product[]
     */
    private function hydrateProductList(array $productDataList): array
    {
        return array_map(function ($productData) {
            return new Product(
                $productData['id'],
                $productData['nome'],
                (float)$productData['preco'], // Garante que o preço seja float
                $productData['imagem_url']
            );
        }, $productDataList);
    }
}