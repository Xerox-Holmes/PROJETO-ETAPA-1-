<?php

namespace App\Services;

use App\Models\Produto;

class ProdutoService
{
    public function getAll()
    {
        return Produto::all();
    }

    public function getById($id)
    {
        return Produto::findOrFail($id);
    }

    public function create(array $data)
    {
        return Produto::create($data);
    }

    public function update($id, array $data)
    {
        $produto = Produto::findOrFail($id);
        $produto->update($data);
        return $produto;
    }

    public function delete($id)
    {
        $produto = Produto::findOrFail($id);
        $produto->delete();
    }
}