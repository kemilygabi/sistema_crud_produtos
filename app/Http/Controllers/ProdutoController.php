<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Fornecedor;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function index() {
        $produtos = Produto::with('fornecedor')->get();
        return view('produtos.index', compact('produtos'));
    }

    public function create() {
        $fornecedores = Fornecedor::all();
        return view('produtos.create', compact('fornecedores'));
    }

    public function store(Request $request) {
        $request->validate([
            'nome' => 'required',
            'preco' => 'required|numeric',
            'quantidade' => 'required|integer',
            'fornecedor_id' => 'required|exists:fornecedors,id',
        ]);

        Produto::create($request->all());
        return redirect()->route('produtos.index')->with('success', 'Produto cadastrado!');
    }

    public function edit(string $id) {
        $produto = Produto::findOrFail($id);
        $fornecedores = Fornecedor::all();
        return view('produtos.edit', compact('produto', 'fornecedores'));
    }

    public function update(Request $request, string $id) {
        $request->validate([
            'nome' => 'required',
            'preco' => 'required|numeric',
            'quantidade' => 'required|integer',
            'fornecedor_id' => 'required|exists:fornecedors,id',
        ]);

        $produto = Produto::findOrFail($id);
        $produto->update($request->all());

        return redirect()->route('produtos.index')->with('success', 'Produto atualizado!');
    }

    public function destroy(string $id) {
        Produto::findOrFail($id)->delete();
        return redirect()->route('produtos.index')->with('success', 'Produto excluído!');
    }
}