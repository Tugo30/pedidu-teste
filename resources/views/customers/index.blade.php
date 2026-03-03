@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Lista de Usuários</h2>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">
        Novo Usuário
    </a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nome</th>
            <th>Email</th>
            <th>Cidade</th>
            <th>Estado</th>
            <th width="150">Ações</th>
        </tr>
    </thead>
    <tbody>
        @forelse($customers as $customer)
            <tr>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->cidade }}</td>
                <td>{{ $customer->estado }}</td>
                <td>
                    <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-sm btn-warning">Editar</a>

                    <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza?')">
                            Excluir
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">Nenhum usuário cadastrado</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection