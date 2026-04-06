<?php

namespace App\Http\Controllers;

use App\Models\Fornecedor;
use Illuminate\Http\Request;

class FornecedorController extends Controller
{
    public function index() {
        $fornecedores = Fornecedor::all();
        return view('fornecedores.index', compact('fornecedores'));
    }

    public function create() {
        return view('fornecedores.create');
    }

    public function store(Request $request) {
        $request->validate(['nome' => 'required', 'email' => 'required|email|unique:fornecedors']);
        Fornecedor::create($request->all());
        return redirect()->route('fornecedores.index')->with('success', 'Fornecedor criado!');
    }
}