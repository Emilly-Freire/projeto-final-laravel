<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class ItemPerdidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge(
            collect($this->all())->map(function ($value) {
                return is_string($value)
                    ? Str::upper($value)
                    : $value;
            })->toArray()
        );
    }

    public function messages(): array
    {
        return [
            'required' => 'O preenchimento deste campo é obrigatório!',
            'max' => 'Este campo possui tamanho máximo de :max caracteres!',
            'min' => 'Este campo possui tamanho mínimo de :min caracteres!',
        ];
    }

    public function rules(): array
    {
        return [
            'tipo_id' => 'required|exists:tipo_item,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nome' => 'required|min:3|max:100',
            'descricao' => 'required|min:10|max:500',
            'local_achado' => 'required|max:100',
            'nome_achador' => 'required|max:100',
            'data_cadastro' => 'required|date',
        ];
    }
}