<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EntregaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'nome_retirante' => 'required|max:100',
            'documento_retirante' => 'required|max:30',
            'data_retirada' => 'required|date',
            'funcao_retirante' => 'required|max:100',
            'observacao' => 'nullable|max:500',
        ];

        if ($this->isMethod('post')) {
            $rules['item_id'] = 'required|exists:item,id';
        }

        return $rules;
    }
}
