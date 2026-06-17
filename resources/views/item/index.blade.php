

<table>
    <thead>
        <th>ITEM</th>
        <th>TIPO</th>
        <th>AÇÕES</th>
    </thead>

    <tbody>
        <tr>
            <td>IMAGEM GENÉRICA QUE VAI APARECER DE UM ITEM ESPECIFICO</td>
            <td>{{ $tipo->id }}</td>
            <td>
                <a href="{{route('item.show', $item->id)}}">MOSTRA</a>
                <a href="{{route('item.edit', $item->id)}}">EDITA</a>
                <a href="{{route('item.destroy', $item->id)}}" method="POST" id="form_{{$item->id}}">APAGA</a>
            </td>
        </tr>
    </tbody>
</table>
