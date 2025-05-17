<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SedeUpdateRequest extends FormRequest
{    /**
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
            Rule::unique('sedes','nome')->ignore($this->route('sede')),
           ] ,
           "telefone"=> ["bail","required","max_digits:9",Rule::unique('sedes','nome')->ignore($this->route('sede'))],
           "email" => ["bail","required","email",Rule::unique('sedes','nome')->ignore($this->route('sede'))],
           "data_fundacao"=> "bail|required|date",
           "capacidade_de_alunos" => "bail|required",
           "provincia_id" => "bail|required",
           "tipo" => "bail|required",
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
           "nome.unique" => "Este nome de sede Já Existe",
           "telefone.unique" => "Este :attribute Já Existe",
           "telefone.max_digits" => "O campo :attribute deve ter nove 9 números",
       ];
   }
}
