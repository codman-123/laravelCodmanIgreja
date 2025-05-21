<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aluno;
use App\Models\Sede;
use Hash;
use Illuminate\Http\Request;
use Validator;

class Student extends Controller
{

    public function list()
    {
        $data['students'] = Aluno::join('sedes', 'sedes.id', 'alunos.sede_id')
            ->select('alunos.*', 'sedes.nome as sede_name')
            ->orderByDesc('id')
            ->get();

        $data['sedes'] = Sede::orderByDesc('id')->get();
        return view('admin.menu.usuario.student.aluno', $data);
    }

    public function store(Request $request)
    {
        try {

            $field_required = "Campo obrigatório!";

            $validating = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'required|email|unique:alunos,email',
                'birth_date' => 'required',
/*                 'address' => 'required', */
                'phone_number' => 'required',
                'password' => 'required',
                'bi' => 'required',
                'status' => 'required',
                'sede' => 'required',
            ], [
                'name.required' => $field_required,
                'email.required' => $field_required,
                'birth_date.required' => $field_required,
                /* 'address.required' => $field_required, */
                'phone_number.required' => $field_required,
                'password.required' => $field_required,
                'bi.required' => $field_required,
                'status.required' => $field_required,
                'sede.required' => $field_required,
            ]);

            if ($validating->fails()) {
                return redirect()->back()->withErrors($validating)->withInput();
            }

            $store = Aluno::create([
                'nome' => $request->name,
                'email' => $request->email,
                'data_nascimento' => $request->birth_date,
                /* 'endereco' => $request->address, */
                'telefone' => $request->phone_number,
                'password' => Hash::make($request->password),
                'bi' => $request->bi,
                'status' => $request->status,
                'sede_id' => $request->sede,
                'tipo' => 'N/D',
            ]);

            if ($store) {
                return redirect()->back()->with('success', 'Aluno cadastrado');
            }

        } catch (\Exception $error) {
            return redirect()->back()->with('error', 'Houve um erro ao cadastrar Aluno, Erro: '.$error->getMessage());
        }
    }

    public function update(Request $request, string $id)
    {
        try {

            $field_required = "Campo obrigatório!";

            $validating = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'required|email|unique:alunos,email,' . $id,
                'birth_date' => 'required',
/*                 'address' => 'required', */
                'phone_number' => 'required',
                'password' => 'required',
                'bi' => 'required',
                'status' => 'required',
                'sede' => 'required',
            ], [
                'name.required' => $field_required,
                'email.required' => $field_required,
                'birth_date.required' => $field_required,
                /* 'address.required' => $field_required, */
                'phone_number.required' => $field_required,
                'password.required' => $field_required,
                'bi.required' => $field_required,
                'status.required' => $field_required,
                'sede.required' => $field_required,
            ]);

            if ($validating->fails()) {
                return redirect()->back()->withErrors($validating)->withInput();
            }

            $update = Aluno::where('id', $id)->update([
                'nome' => $request->name,
                'email' => $request->email,
                'data_nascimento' => $request->birth_date,
                /* 'endereco' => $request->address, */
                'telefone' => $request->phone_number,
                'password' => Hash::make($request->password),
                'bi' => $request->bi,
                'status' => $request->status,
                'sede_id' => $request->sede,
                'tipo' => 'N/D',
            ]);

            if ($update) {
                return redirect()->back()->with('success', 'Dados do Aluno actualizado');
            }

        } catch (\Exception $error) {
            return redirect()->back()->with('error', 'Houve um erro ao actualizar dados do Aluno');
        }
    }

    public function remove(string $id)
    {
        try {
            $remove = Aluno::where('id', $id)->delete();
            if ($remove) {
                return redirect()->back()->with('success', 'Aluno removido');
            }
        } catch (\Exception $error) {
            return redirect()->back()->with('error', 'Houve um erro ao remover Aluno');
        }
    }

}
