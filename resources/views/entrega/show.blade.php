@extends('template/main',
    [
        'titulo'=>"Sistema de Achados e Perdidos",
        'cabecalho' => 'Informações da Entrega',
        'rota' => '',
    ]
)

@section('conteudo')

    @if($entrega->item->foto)
        <div class="mb-3">
            <label>Foto do item</label>
            <br>
            <img src="{{ asset('storage/' . $entrega->item->foto) }}" alt="Foto do item" class="img-fluid" style="max-width: 300px;">
        </div>
    @endif

    <div class="mb-3">
        <label>Item</label>
        <input type="text"
            name="item_id"
            class="form-control"
            value="{{ $entrega->item->tipo->nome }}"
            disabled>
    </div>

    <div class="mb-3">
        <label>Nome do retirante</label>
        <input type="text"
            name="nome_retirante"
            class="form-control"
            value="{{ $entrega->nome_retirante }}"
            disabled>
    </div>

    <div class="mb-3">
        <label>Documento (CPF)</label>
        <input type="text"
            name="documento_retirante"
            class="form-control"
            value="{{ $entrega->documento_retirante }}"
            disabled>
    </div>

    <div class="mb-3">
        <label>Função do retirante</label>
        <input type="text"
            name="funcao_retirante"
            class="form-control"
            value="{{ $entrega->funcao_retirante }}"
            disabled>
    </div>

    <div class="mb-3">
        <label>Data da retirada</label>
        <input type="date"
            name="data_retirada"
            class="form-control"
            value="{{ $entrega->data_retirada }}"
            disabled>
    </div>

    <div class="mb-3">
        <label>Observação</label>
        <textarea name="observacao"
                class="form-control" disabled>{{ $entrega->observacao }}</textarea>
    </div>

    @if($entrega->item->status)
        <div class="alert alert-success" role="alert">
            O item foi perdido novamente.
        </div>
    @else
        <div class="alert alert-danger" role="alert">
            O item já foi entregue ao dono.
        </div>
    @endif

    <a href="{{ route('entrega.index') }}" class="btn btn-secondary">Voltar</a>
    <a href="{{ route('entrega.edit', $entrega->id) }}" class="btn btn-primary">Editar</a>
    <form action="{{ route('entrega.destroy', $entrega->id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Excluir</button>
    </form>
@endsection