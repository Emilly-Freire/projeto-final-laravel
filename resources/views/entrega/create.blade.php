@extends('template/main',
    [
        'titulo'=>"Sistema de Achados e Perdidos",
        'cabecalho' => 'Cadastrar Entrega de Item',
        'rota' => '',
    ]
)

@section('conteudo')
    <form action="{{ route('entrega.store') }}" method="POST">
        @csrf

        <input type="hidden" name="item_id" value="{{ $item->id }}">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-3">
            <label>Nome do retirante</label>
            <input type="text"
                name="nome_retirante"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Função do retirante</label>
            <input
                type="text"
                name="funcao_retirante"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Documento (RG ou CPF)</label>
            <input type="text"
                name="documento_retirante"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Data da retirada</label>
            <input type="date"
                name="data_retirada"
                class="form-control"
                value="{{ date('Y-m-d') }}">
        </div>

        <div class="mb-3">
            <label>Observação</label>
            <textarea name="observacao"
                    class="form-control"></textarea>
        </div>

        <button class="btn btn-success">
            Confirmar entrega
        </button>

    </form>
@endsection