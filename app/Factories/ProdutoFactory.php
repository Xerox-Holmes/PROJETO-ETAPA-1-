<?php

namespace App\Factories;

use App\Models\Produto;

class ProdutoFactory
{
    public static function create(array $data): Produto
    {
        return new Produto($data);
    }
}