<?php

// Caminho para o arquivo do banco de dados na mesma pasta
$dbPath = __DIR__ . '/loja.sqlite';

try {
    // Apaga o banco de dados antigo, se existir, para garantir um começo limpo
    if (file_exists($dbPath)) {
        unlink($dbPath);
    }

    // Cria uma nova conexão. O arquivo será criado automaticamente.
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Cria a tabela 'produtos'
    $pdo->exec('
    CREATE TABLE produtos (
        id INTEGER PRIMARY KEY,
        nome TEXT,
        preco REAL,
        imagem_url TEXT
    );');

     // Insere os 10 produtos (usando suas imagens)
        $pdo->exec("INSERT INTO produtos (nome, preco, imagem_url) VALUES ('Polvo Articulado 3D', 39.90, 'img/polvo.webp');");
        $pdo->exec("INSERT INTO produtos (nome, preco, imagem_url) VALUES ('Tubarão Articulado 3D', 49.90, 'img/tubarao.jpeg');");
        $pdo->exec("INSERT INTO produtos (nome, preco, imagem_url) VALUES ('Crocodilo Roxo Articulado', 45.00, 'img/crocodilo.webp');");
        $pdo->exec("INSERT INTO produtos (nome, preco, imagem_url) VALUES ('Vaso Decorativo Baby Groot', 59.90, 'img/groot.jpg');");
        $pdo->exec("INSERT INTO produtos (nome, preco, imagem_url) VALUES ('Filamento PLA Premium (Várias Cores)', 99.90, 'img/filamento.jpeg');");
        $pdo->exec("INSERT INTO produtos (nome, preco, imagem_url) VALUES ('Kit Decoração Geek (TARDIS + Torre)', 120.00, 'img/kit-geek.jpg');");
        $pdo->exec("INSERT INTO produtos (nome, preco, imagem_url) VALUES ('Beserker Action Figure', 149.90, 'img/beserker.webp');");
        $pdo->exec("INSERT INTO produtos (nome, preco, imagem_url) VALUES ('Mini Dummy 13 Articulado', 89.90, 'img/minidummy.webp');");
        $pdo->exec("INSERT INTO produtos (nome, preco, imagem_url) VALUES ('Boneco Magnético Articulado', 99.50, 'img/shopping.webp');");
        $pdo->exec("INSERT INTO produtos (nome, preco, imagem_url) VALUES ('Futura GT Concept Car', 215.00, 'img/carro-futura.jpg');");
    echo "<h1>SUCESSO!</h1>";
    echo "<p>O banco de dados 'loja.sqlite' e a tabela 'produtos' foram criados corretamente.</p>";
    echo "<p>Você já pode acessar a página principal do site.</p>";

} catch (PDOException $e) {
    echo "<h1>ERRO AO CRIAR O BANCO DE DADOS</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}