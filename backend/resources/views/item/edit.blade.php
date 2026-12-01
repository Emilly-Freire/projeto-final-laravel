@extends('template/main',
    [
        'titulo'=>"Sistema de Achados e Perdidos",
        'cabecalho' => 'Editar informações do Item',
        'rota' => '',
    ]
)

@section('conteudo')
    <form action="{{ route('item.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="page-form">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Foto do Item</label>
            @if($item->foto)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto atual do item" class="img-thumbnail" style="max-width: 180px;">
                </div>
            @endif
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
                    <option value="{{ $tipo->id }}" {{ old('tipo_id', $item->tipo_id) == $tipo->id ? 'selected' : '' }}>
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
                value="{{ old('nome', $item->nome) }}"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Descrição</label>
            <textarea
                name="descricao"
                class="form-control"
                rows="4"
            >{{ old('descricao', $item->descricao) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Data</label>
            <input
                type="date"
                name="data_cadastro"
                class="form-control"
                value="{{ old('data_cadastro', $item->data_cadastro) }}"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Status do Item</label>

            <select name="status" class="form-select">
                <option value="1" {{ old('status', $item->status) == 1 ? 'selected' : '' }}>
                    Perdido
                </option>

                <option value="0" {{ old('status', $item->status) == 0 ? 'selected' : '' }}>
                    Achado / Entregue ao dono
                </option>
            </select>
        </div>

        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Atualizar Item</button>
        </div>

    </form>
@endsection
