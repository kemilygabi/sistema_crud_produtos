<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    //incluir o fornecedor_id aqui!
    protected $fillable = ['nome', 'preco', 'quantidade', 'fornecedor_id'];

    // relacionar que o produto pertence a um fornecedor
    public function fornecedor()
    {
        return $this->belongsTo(Fornecedor::class);
    }
}
