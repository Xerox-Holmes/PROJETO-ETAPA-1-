<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CategoriaService;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    private CategoriaService $categoriaService;

    public function __construct(CategoriaService $categoriaService)
    {
        $this->categoriaService = $categoriaService;
    }

    public function index()
    {
        return $this->categoriaService->getAll();
    }

    public function show($id)
    {
        return $this->categoriaService->getById($id);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:50'
        ]);

        return response()->json(
            $this->categoriaService->create($request->all()),
            201
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nome' => 'sometimes|string|max:50'
        ]);

        return response()->json(
            $this->categoriaService->update($id, $request->all())
        );
    }

    public function destroy($id)
    {
        $this->categoriaService->delete($id);

        return response()->json(['message' => 'Categoria deletada com sucesso']);
    }
}