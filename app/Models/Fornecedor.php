<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fornecedor extends Model
{
    //permitir que o Laravel salve esses campos no banco
    protected $fillable = ['nome', 'email'];

    //um fornecedor tem muitos produtos
    public function produtos()
    {
        return $this->hasMany(Produto::class);
    }
}
