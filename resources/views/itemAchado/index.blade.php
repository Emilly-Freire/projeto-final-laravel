@extends('template/main',
    [
        'titulo'=>"Sistema de Achados e Perdidos",
        'cabecalho' => 'Itens Encontrados',
        'rota' => '',
        'class' => App\Models\Item::class,
    ]
)

@section('conteudo')
    <table class="table align-middle caption-top table-striped">
        <thead>
            <th class="text-secondary">ITEM</th>
            <th class="d-none d-md-table-cell text-secondary">TIPO</th>
        </thead>

        <tbody>
            @foreach($itemsAchados as $i)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <img
                                src="{{ asset('storage/'.$i->foto) }}"
                                alt="Foto do item"
                                class="rounded-circle me-2"
                                width="80"
                                height="80"
                            >
                        </div>
                    </td>
                    <td class="d-none d-md-table-cell">{{ $i->tipo->nome }}</td>
                    <td>
                        <a href="{{route('itemAchado.show', $i->id)}}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#0d6efd" class="bi bi-info-circle-fill" viewBox="0 0 16 16">
                                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2"/>
                            </svg>
                        </a>
                        <a href="{{route('itemAchado.edit', $i->id)}}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#5cb85c" class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2v1z"/>
                                <path d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466z"/>
                            </svg>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection