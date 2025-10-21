<?php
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
        return array_map(function ($productData) {
            return new Product(
                $productData['id'],
                $productData['nome'],
                $productData['preco'],
                $productData['imagem_url']
            );
        }, $productDataList);
    }
}