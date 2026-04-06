@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-warning">
    <div class="card-header bg-warning text-dark">
        <h3 class="mb-0">Editar Fornecedor</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('fornecedores.update', $fornecedor->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-bold">Nome da Empresa</label>
                <input type="text" name="nome" class="form-control" value="{{ $fornecedor->nome }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">E-mail</label>
                <input type="email" name="email" class="form-control" value="{{ $fornecedor->email }}" required>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('fornecedores.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-warning px-4">Atualizar</button>
            </div>
        </form>
    </div>
</div>
@endsection