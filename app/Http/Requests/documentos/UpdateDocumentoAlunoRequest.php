<?php

namespace App\Http\Requests\documentos;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDocumentoAlunoRequest extends FormRequest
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
            "path" => "bail|nullable|file|mimes:pdf,epub,docx",
            "aluno_id" => "bail|required",
            "sede_id" => "bail|required",
        ];
    }

    public function attributes()
    {
        return [
            "path" => "ficheiro",
            "aluno_id" => "aluno",
            "sede_id" => "sede",
        ];   
    }
    public function messages()
    {
        
        return [
            "required" => "O campo :attribute é obrigatório",
            "path.mimes" => "O ficheiro deve ser do tipo : pdf,docx e epub",
        ];
    }
}
