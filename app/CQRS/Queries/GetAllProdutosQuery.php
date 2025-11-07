<?php

namespace App\CQRS\Queries;

use App\Models\Produto;

class GetAllProdutosQuery
{
    public function handle()
    {
        return Produto::all();
    }
}