<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CursoRequestUpdate extends FormRequest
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
            "nome" => [ "bail","required",Rule::unique('cursos','nome')->ignore($this->route('curso'))],
            "capa" => "bail|mimes:png,jpg,jpeg|image|nullable",
            "descricao" => "bail|required",
            "horario_inicio" => "bail|required", 
            "horario_fim" => "bail|required", 
            "status" => "bail|required",
            "duracao" => "bail|required",
            "sede_id" => "bail|required",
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
