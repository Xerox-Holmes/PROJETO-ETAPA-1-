<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProdutoService;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    private ProdutoService $produtoService;

    public function __construct(ProdutoService $produtoService)
    {
        $this->produtoService = $produtoService;
    }

    public function index()
    {
        return $this->produtoService->getAll();
    }

    public function show($id)
    {
        return $this->produtoService->getById($id);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:50',
            'tipo' => 'required|in:Linguiça,Salame,Bacon,Presunto,Torresmo,Queijo,Outro',
            'peso' => 'required|string|max:50',
            'preco' => 'required|numeric',
            'estoque' => 'sometimes|integer',
            'descricao' => 'nullable|string',
            'categoria_id' => 'nullable|exists:categorias,id',
        ]);

        return response()->json(
            $this->produtoService->create($request->all()),
            201
        );
    }
}