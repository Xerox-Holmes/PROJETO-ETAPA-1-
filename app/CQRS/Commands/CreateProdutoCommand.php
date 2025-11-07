<?php

namespace App\CQRS\Commands;

use App\Factories\ProdutoFactory;

class CreateProdutoCommand
{
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function handle()
    {
        $produto = \App\Models\Produto::create($this->data);
        return $produto;
    }
}