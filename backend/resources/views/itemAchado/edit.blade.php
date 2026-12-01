@extends('template/main',
    [
        'titulo'=>"Sistema de Achados e Perdidos",
        'cabecalho' => 'Editar informações do Item',
        'rota' => '',
    ]
)

@section('conteudo')
    <form action="{{ route('itemAchado.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="page-form">
        @csrf
        @method('PUT')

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
