<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SedeRequest extends FormRequest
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
            "nome" => "bail|required" ,
            "telefone"=> "bail|required|unique:sedes,telefone,$this->telefone",
            "email" => "bail|required|email|unique:sedes,email,$this->email",
            "data_fundacao"=> "bail|required|date",
            "capacidade_de_alunos" => "bail|required",
            "provincia_id" => "bail|required",
            "tipo" => "bail|required",
            "status_id" => "bail|required",
        ];
    }


    public function attributes()
    {
        return [
            "data_fundacao" => "data de fundação",
            "provincia_id" => "província",
            "status_id" => "status",
        ];
    }

    public function messages()
    {
        return [
            "required" => "O campo :attribute é obrigatório",
            "email.unique" => "Este :attribute Já Existe",
            "telefone.unique" => "Este :attribute Já Existe",
        ];
    }
}
