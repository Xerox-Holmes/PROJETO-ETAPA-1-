<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory; // <- precisa vir aqui

    protected $fillable = [
        'nome',
    ];

    public function produtos()
    {
        return $this->hasMany(\App\Models\Produto::class);
    }
}