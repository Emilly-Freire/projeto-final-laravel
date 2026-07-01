@extends('template/main',
    [
        'titulo'=>"Sistema de Achados e Perdidos",
        'cabecalho' => 'Editar informações da Entrega do Item',
        'rota' => '',
    ]
)

@section('conteudo')
    <form action="{{ route('entrega.update', $entrega->id) }}" method="POST" class="page-form">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nome do retirante</label>
            <input type="text"
                name="nome_retirante"
                class="form-control"
                value="{{ old('nome_retirante', $entrega->nome_retirante) }}">
        </div>

        <div class="mb-3">
            <label>Documento (CPF)</label>
            <input type="text"
                name="documento_retirante"
                class="form-control"
                value="{{ old('documento_retirante', $entrega->documento_retirante) }}">
        </div>

        <div class="mb-3">
            <label>Função do retirante</label>
            <input type="text"
                name="funcao_retirante"
                class="form-control"
                value="{{ old('funcao_retirante', $entrega->funcao_retirante) }}">
        </div>

        <div class="mb-3">
            <label>Data da retirada</label>
            <input type="date"
                name="data_retirada"
                class="form-control"
                value="{{ old('data_retirada', $entrega->data_retirada) }}">
        </div>

        <div class="mb-3">
            <label>Observação</label>
            <textarea name="observacao"
                    class="form-control">{{ old('observacao', $entrega->observacao) }}</textarea>
        </div>

        <button class="btn btn-success">
            Atualizar entrega
        </button>

    </form>

@endsection
