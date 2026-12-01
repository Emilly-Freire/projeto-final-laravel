<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\ItemPerdidoRequest;

class ItemRequest extends ItemPerdidoRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'status' => ['required', 'boolean'],
            'local_achado' => ['required', 'string', 'max:100'],
            'nome_achador' => ['required', 'string', 'max:100'],
            'funcao_achador' => ['required', 'string', 'max:100'],
        ]);
    }
}
