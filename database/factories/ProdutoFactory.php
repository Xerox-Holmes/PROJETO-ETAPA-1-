<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Produto;
use App\Models\Categoria;

class ProdutoFactory extends Factory
{
    protected $model = Produto::class;

    public function definition(): array
    {
        return [
            'nome' => $this->faker->word(),
            'preco' => $this->faker->randomFloat(2, 5, 200),
            'estoque' => $this->faker->numberBetween(1, 100),
            'categoria_id' => Categoria::factory(),
            'tipo' => $this->faker->randomElement(['Linguiça', 'Salame', 'Bacon', 'Presunto', 'Torresmo', 'Queijo', 'Outro']),
            'peso' => $this->faker->randomElement(['200g', '500g', '1kg']),
            'descricao' => $this->faker->sentence(),    
        ];
    }
}