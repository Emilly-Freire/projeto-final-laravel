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
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'nome_achador' => ['required', 'string', 'max:100'],
            'funcao_achador' => ['required', 'string', 'max:100'],
        ]);
    }
}
