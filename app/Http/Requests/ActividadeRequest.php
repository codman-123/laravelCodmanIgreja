<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ActividadeRequest extends FormRequest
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
            "nome" => "bail|required|unique:actividades,nome,$this->nome",
            "descricao" => "bail|required",
            "data_inicio" => "bail|required|date",
            "data_fim" => "bail|required|date",
            "horario_inicio" => "bail|required",
            "horario_fim" => "bail|required",
            "local" => "bail|required",
            "sede_id" => "bail|required",
            "status" => "bail|required",
        ];
    }

    public function attributes()
    {
        return [
            "data_inicio" => "data de início", 
            "data_fim" => "data de fim", 
            
            "horario_inicio" => "horário de início", 
            "horario_fim" => "horário de fim", 
            "sede_id" => "sede",
            "descrição" => "descrição",
        ];
    }

    public function messages()
    {
        return [
            "required" => "O campo :attribute é obrigatório",
            "nome.unique" => "Já Existe uma Actividade Com Este Nome",
        ];
    }
}
