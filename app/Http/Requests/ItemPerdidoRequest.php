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
            'tipo_id.required' => 'O tipo é obrigatório.',
            'nome.required' => 'O nome é obrigatório.',
            'descricao.required' => 'A descrição é obrigatória.',
            'local_achado.required' => 'O local encontrado é obrigatório.',
            'nome_achador.required' => 'O nome de quem encontrou é obrigatório.',
            'data_cadastro.required' => 'A data é obrigatória.',
        ];
    }

    public function rules(): array
    {
        $rules = [
            'tipo_id' => 'required|exists:tipo_item,id',
            'foto' => 'nullable|image|max:2048',
            'nome' => 'nullable|min:3|max:100',
            'descricao' => 'nullable|min:10|max:500',
            'data_cadastro' => 'required|date',
            'status' => 'nullable|boolean',
        ];

        if ($this->isMethod('post')) {
            $rules['local_achado'] = 'required|max:100';
            $rules['nome_achador'] = 'required|max:100';
            $rules['funcao_achador'] = 'required|max:100';
        }

        return $rules;
    }
}