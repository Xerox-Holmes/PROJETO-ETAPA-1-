<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Produto;
use App\Models\Categoria;

class ProdutoTest extends TestCase
{
    use RefreshDatabase;

    public function test_cria_produto()
    {
        $produto = Produto::factory()->create();
        $this->assertNotEmpty($produto->nome);
    }
}