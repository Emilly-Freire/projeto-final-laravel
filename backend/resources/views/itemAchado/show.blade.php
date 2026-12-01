@extends('template/main',
    [
        'titulo'=>"Sistema de Achados e Perdidos",
        'cabecalho' => 'Informações do Item',
        'rota' => '',
    ]
)

@section('conteudo')
    <div class="card mb-3">
        <div class="row g-0">
            <div class="col-md-4">
                <img
                    src="{{ asset('storage/'.$item->foto) }}"
                    alt="Foto do item"
                    class="img-fluid rounded-start"
                >
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title">{{ $item->nome ?? 'Sem nome' }}</h5>
                    <p class="card-text"><strong>Tipo:</strong> {{ $item->tipo->nome }}</p>
                    <p class="card-text"><strong>Descrição:</strong> {{ $item->descricao }}</p>
                    <p class="card-text"><strong>Data de Cadastro:</strong> {{ $item->data_cadastro }}</p>
                </div>
            </div>
        </div>
    </div>
    <a href="{{ route('itemAchado.index') }}" class="btn btn-secondary">Voltar</a>
    <a href="{{ route('itemAchado.edit', $item->id) }}" class="btn btn-primary">Editar</a>
@endsection