<?php

// Caminho para o arquivo do banco de dados na raiz do projeto
$dbPath = __DIR__ . '/../loja.sqlite';

try {
    // Apenas conecta ao banco de dados. Não tenta criar nada.
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo "ERRO DE CONEXÃO COM O BANCO DE DADOS: " . $e->getMessage();
    exit();
}