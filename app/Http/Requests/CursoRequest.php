<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CursoRequest extends FormRequest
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
            "nome" => "bail|required|unique:cursos,nome,$this->nome",
            "capa" => "bail|required|mimes:png,jpg,jpeg|image",
            "descricao" => "bail|required",
            "horario_inicio" => "bail|required", 
            "horario_fim" => "bail|required", 
            "duracao" => "bail|required",
            "sede_id" => "bail|nullable",
            "status" => "bail|required",
        ];
    }

    public function attributes()
    {
        return [
            "horario_inicio" => "horário de início", 
            "horario_fim" => "horário de fim", 
            "sede_id" => "sede",
            "duracao" => "duração",
        ];
    }

    public function messages()
    {
        return [
            "required" => "O campo :attribute é obrigatório", 
            "nome.unique" => "Já Existe um Curso com Este Nome", 
        ];
    }
}
