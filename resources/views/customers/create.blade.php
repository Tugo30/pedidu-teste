@extends('layouts.app')

@section('content')
    <h2>Novo Usuário</h2>

    <form action="{{ route('customers.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nome</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>


        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label>CEP</label>
            <input type="text" name="cep" id="cep" class="form-control @error('cep') is-invalid @enderror" value="{{ old('cep') }}">
            @error('cep')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div id="cep-loading" class="text-muted" style="display:none;">
            <span class="spinner-border spinner-border-sm"></span>
            Buscando CEP...
        </div>

        <div class="mb-3">
            <label>Logradouro</label>
            <input type="text" name="logradouro" id="logradouro" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label>Número</label>
            <input type="text" name="numero" class="form-control @error('numero') is-invalid @enderror" value="{{ old('numero') }}">
            @error('numero')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Bairro</label>
            <input type="text" name="bairro" id="bairro" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label>Cidade</label>
            <input type="text" name="cidade" id="cidade" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <input type="text" name="estado" id="estado" class="form-control" readonly>
        </div>

        {{-- @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif --}}


        <button class="btn btn-success">Salvar</button>
    </form>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            let cepInput = document.getElementById('cep');
            let loading = document.getElementById('cep-loading');

            // 🔹 MÁSCARA
            cepInput.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');

                if (value.length > 5) {
                    value = value.slice(0, 5) + '-' + value.slice(5, 8);
                }

                this.value = value;
            });

            // 🔹 BUSCA CEP
            cepInput.addEventListener('blur', function() {

                let cep = this.value.replace(/\D/g, '');

                if (cep.length !== 8) {
                    mostrarErro("CEP deve conter 8 números");
                    limparCampos();
                    return;
                }

                loading.style.display = 'block';

                fetch(`/cep/${cep}`)
                    .then(response => response.json())
                    .then(data => {

                        loading.style.display = 'none';

                        if (!data) {
                            mostrarErro("CEP não encontrado");
                            limparCampos();
                            return;
                        }

                        limparErro();

                        document.getElementById('logradouro').value = data.logradouro || '';
                        document.getElementById('bairro').value = data.bairro || '';
                        document.getElementById('cidade').value = data.localidade || '';
                        document.getElementById('estado').value = data.uf || '';
                    })
                    .catch(error => {
                        loading.style.display = 'none';
                        mostrarErro("Erro ao buscar CEP");
                        limparCampos();
                    });

            });

            function mostrarErro(mensagem) {
                let erro = document.getElementById("cep-erro");

                if (!erro) {
                    erro = document.createElement("div");
                    erro.id = "cep-erro";
                    erro.style.color = "red";
                    cepInput.parentNode.appendChild(erro);
                }

                erro.innerText = mensagem;
                cepInput.style.border = "2px solid red";
            }

            function limparErro() {
                let erro = document.getElementById("cep-erro");
                if (erro) erro.remove();
                cepInput.style.border = "";
            }

            function limparCampos() {
                document.getElementById('logradouro').value = '';
                document.getElementById('bairro').value = '';
                document.getElementById('cidade').value = '';
                document.getElementById('estado').value = '';
            }

        });
    </script>
@endsection
