@extends('layouts.app')

@section('content')

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2>Editar Usuário</h2>

    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nome</label>
            <input type="text" name="name" class="form-control"
                value="{{ old('name', $customer->name) }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                value="{{ old('email', $customer->email) }}" required>
        </div>

        <div class="mb-3">
            <label>CEP</label>
            <input type="text" name="cep" id="cep" class="form-control"
                value="{{ old('cep', $customer->cep) }}" required>
        </div>

        <div class="mb-3">
            <label>Logradouro</label>
            <input type="text" name="logradouro" id="logradouro" class="form-control"
                value="{{ old('logradouro', $customer->logradouro) }}" readonly>
        </div>

        <div class="mb-3">
            <label>Número</label>
            <input type="text" name="numero" class="form-control"
                value="{{ old('numero', $customer->numero) }}" required>
        </div>

        <div class="mb-3">
            <label>Bairro</label>
            <input type="text" name="bairro" id="bairro" class="form-control"
                value="{{ old('bairro', $customer->bairro) }}" readonly>
        </div>

        <div class="mb-3">
            <label>Cidade</label>
            <input type="text" name="cidade" id="cidade" class="form-control"
                value="{{ old('cidade', $customer->cidade) }}" readonly>
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <input type="text" name="estado" id="estado" class="form-control"
                value="{{ old('estado', $customer->estado) }}" readonly>
        </div>

        <button class="btn btn-primary">Atualizar</button>
    </form>

@endsection