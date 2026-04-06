@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Lista de Fornecedores</h2>
    <a href="{{ route('fornecedores.create') }}" class="btn btn-success">Novo Fornecedor</a>
</div>

<div class="card shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th class="text-center">Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($fornecedores as $f)
                <tr>
                    <td>{{ $f->id }}</td>
                    <td>{{ $f->nome }}</td>
                    <td>{{ $f->email }}</td>
                    <td class="text-center">
                        <a href="{{ route('fornecedores.edit', $f->id) }}" class="btn btn-sm btn-warning">Editar</a>

                        <form action="{{ route('fornecedores.destroy', $f->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Excluir este fornecedor?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4">Nenhum fornecedor cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

