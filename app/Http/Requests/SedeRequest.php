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
            "nome" => [
                "bail",
                "required",
                "unique:sedes,nome,$this->nome"

            ] ,
            "telefone"=> "bail|required|unique:sedes,telefone,$this->telefone",
            "email" => "bail|required|email|unique:sedes,email,$this->email",
            "data_fundacao"=> "bail|required|date",
            "capacidade_de_alunos" => "bail|required",
            "provincia_id" => "bail|required",
            "tipo_de_sede" => "bail|required",
            "status" => "bail|required",
        ];
    }


    public function attributes()
    {
        return [
            "data_fundacao" => "data de fundação",
            "provincia_id" => "província",
       
        ];
    }

    public function messages()
    {
        return [
            "required" => "O campo :attribute é obrigatório",
            "email.unique" => "Este :attribute Já Existe",
            "nome.unique" => "Esta nome de sede Já Existe",
            "telefone.unique" => "Este :attribute Já Existe",
        ];
    }
}
