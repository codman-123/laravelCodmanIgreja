<?php

namespace App\Http\Requests\Modulo;

use Illuminate\Foundation\Http\FormRequest;

class ModuloRequestCreate extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "nome" => "bail|required",
            "descricao" => "bail|required",
            "status" => "bail|required",
            "sede_id" => "bail|required",
            "curso_id" => "bail|required",
        ];
    }

    public function messages()
    {
        return [
            "required" => "O campo :attribute é obrigatório",
        ];
    }

    public function attributes()
    {
        return [
            "curso_id" => "curso",
            "sede_id" => "sede",
            "descricao" => "descrição",
        ]   ;
    }
}
