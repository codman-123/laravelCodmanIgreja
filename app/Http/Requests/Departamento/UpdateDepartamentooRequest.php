<?php

namespace App\Http\Requests\Departamento;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDepartamentooRequest extends FormRequest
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
                Rule::unique('departamentos','nome')->ignore($this->route("departamento")),
                "bail",
                "required"
            ],
            "user_id" => "bail|required|exists:users,id",
            "sede_id" => "bail|required|exists:sedes,id",
            "status" => "bail|required",
        ];
    }

    public function attributes()
    {
        return [
            "user_id" => "responsável",
            "sede_id" => "sede",
        ];   
    }

    public function messages()
    {
        return [
            "required" => "O Campo :attribute é obrigatório",
            "unique" => "Já Existe um Departamento com Este nome",
            "exists" => "Esta(e) :attribute é inexistente",
        ];
    }
}
