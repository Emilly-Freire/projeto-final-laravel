@extends('template/main',
    [
        'titulo'=>"Sistema de Achados e Perdidos",
        'cabecalho' => 'Novo Item',
        'rota' => '',
    ]
)
@section('conteudo')
    <form action="{{ route('item.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-3">
            <label class="form-label">Foto do Item</label>
            <input
                type="file"
                name="foto"
                class="form-control"
                accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo de item</label>
            <select name="tipo_id" class="form-select">
                @foreach($tipos as $tipo)
                    <option value="{{ $tipo->id }}">
                        {{ $tipo->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nome encontrado no item (opcional)</label>
            <input
                type="text"
                name="nome"
                class="form-control"
                value="{{ old('nome') }}"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Descrição</label>
            <textarea
                name="descricao"
                class="form-control"
                rows="4"
            >{{ old('descricao') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Data</label>
            <input
                type="date"
                name="data_cadastro"
                class="form-control"
                value="{{ old('data_cadastro') }}"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Local Encontrado</label>
            <input
                type="text"
                name="local_achado"
                class="form-control"
                value="{{ old('local_achado') }}"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Nome de quem encontrou</label>
            <input
                type="text"
                name="nome_achador"
                class="form-control"
                value="{{ old('nome_achador') }}"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Função de quem encontrou (Ex: Estudante TADS25, Professora de Matemática, etc)</label>
            <input
                type="text"
                name="funcao_achador"
                class="form-control"
                value="{{ old('funcao_achador') }}"
            >
        </div>

        

        <a href="{{ route('item.index') }}" class="btn btn-secondary">
            Voltar
        </a>

        <button type="submit" class="btn btn-success">
            Salvar
        </button>
    </form>
@endsection