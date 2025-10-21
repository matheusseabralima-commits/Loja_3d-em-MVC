<?php

class Product
{
    public readonly int $id;
    public readonly string $nome;
    public readonly float $preco;
    public readonly string $imagem_url;

    public function __construct(int $id, string $nome, float $preco, string $imagem_url)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->preco = $preco;
        $this->imagem_url = $imagem_url;
    }

    // Exemplo de uma função útil dentro do modelo
    public function getPrecoFormatado(): string
    {
        return 'R$ ' . number_format($this->preco, 2, ',', '.');
    }
}