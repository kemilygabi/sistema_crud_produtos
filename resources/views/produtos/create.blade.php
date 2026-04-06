@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white"><h3>Novo Produto</h3></div>
    <div class="card-body">
        <form action="{{ route('produtos.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nome do Produto</label>
                <input type="text" name="nome" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Fornecedor</label>
                <select name="fornecedor_id" class="form-select" required>
                    <option value="">Selecione...</option>
                    @foreach($fornecedores as $f)
                        <option value="{{ $f->id }}">{{ $f->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3"><label>Preço</label><input type="number" step="0.01" name="preco" class="form-control" required></div>
                <div class="col-md-6 mb-3"><label>Qtd</label><input type="number" name="quantidade" class="form-control" required></div>
            </div>
            <button type="submit" class="btn btn-primary">Salvar Produto</button>
        </form>
    </div>
</div>
@endsection