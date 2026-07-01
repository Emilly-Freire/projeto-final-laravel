@extends('template/main',
    [
        'titulo'=>"Sistema de Achados e Perdidos",
        'cabecalho' => 'Home',
        'rota' => '',
    ]
)

@section('conteudo')
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-3">
                <a href="{{ route('itemAchado.index') }}" class="btn btn-primary btn-lg w-100">Itens Achados</a>
            </div>
            <div class="col-md-6 mb-3">
                <a href="{{ route('item.index') }}" class="btn btn-secondary btn-lg w-100">Itens Perdidos</a>
            </div>
            <div class="col-md-6 mb-3">
                <a href="{{ route('entrega.index') }}" class="btn btn-success btn-lg w-100">Entregas</a>
            </div>
        </div>
    </div>
@endsection