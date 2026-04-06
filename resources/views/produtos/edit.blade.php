@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-warning">
    <div class="card-header bg-warning text-dark">
        <h3 class="mb-0">Editar Produto</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('produtos.update', $produto->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-3">
                <label class="form-label fw-bold">Nome do Produto</label>
                <input type="text" name="nome" class="form-control" value="{{ $produto->nome }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Fornecedor</label>
                <select name="fornecedor_id" class="form-select" required>
                    @foreach($fornecedores as $f)
                        <option value="{{ $f->id }}" {{ $f->id == $produto->fornecedor_id ? 'selected' : '' }}>
                            {{ $f->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Preço (R$)</label>
                    <input type="number" step="0.01" name="preco" class="form-control" value="{{ $produto->preco }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Quantidade</label>
                    <input type="number" name="quantidade" class="form-control" value="{{ $produto->quantidade }}" required>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('produtos.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-warning px-4">Salvar Alterações</button>
            </div>
        </form>
    </div>
</div>
@endsection