<?php

namespace App\Http\Requests\documentos;

use Illuminate\Foundation\Http\FormRequest;

class CreateDocumentoAlunoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function rules(): array
    {
        return [
            "nome" => "bail|required",
            "path" => "bail|required|file|mimes:pdf,epub,docx",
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
