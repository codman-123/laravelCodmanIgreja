<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aluno;
use App\Models\Matricula;
use App\Models\Turma;
use Illuminate\Http\Request;
use Validator;

class Registration extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $data['registrations'] = Matricula::orderByDesc('id')->get();
        $data['classes'] = Turma::orderByDesc('id')->get();
        $data['students'] = Aluno::orderByDesc('id')->get();
        return view('admin.menu.academico.registration.matricula', $data);
    }

    public function store(Request $request)
    {
        try {

            $field_required = "Campo obrigatório!";

            $validating = Validator::make($request->all(), [
                'student' => 'required',
                'cost_pay' => 'required',
                'status' => 'required',
                'class' => 'required',
            ], [
                'student.required' => $field_required,
                'cost_pay.required' => $field_required,
                'status.required' => $field_required,
                'class.required' => $field_required,
            ]);

            if ($validating->fails()) {
                return redirect()->back()->withErrors($validating)->withInput();
            }

            $matricula = Matricula::where('aluno_id', $request->student)
                ->where('turma_id', $request->class)
                ->first();

            if ($matricula) {
                return redirect()->back()->with('error', 'Aluno já matriculado nessa turma');
            }

            $turma = Turma::find($request->class);

            $matriculados = Matricula::where('turma_id', $request->class)->count();

            if ($matriculados >= $turma->capacidade) {
                return redirect()->back()->with('error', 'Capacidade máxima da turma atingida');
            }

            $store = Matricula::create([
                'aluno_id' => $request->student,
                'valor' => $request->cost_pay,
                'status' => $request->status,
                'turma_id' => $request->class,
            ]);

            if ($store) {
                return redirect()->back()->with('success', 'Matrícula cadastrada');
            }

        } catch (\Exception $error) {
            return redirect()->back()->with('error', 'Houve um erro ao cadastrar matrícula');
        }
    }


    public function update(Request $request, string $id)
    {
        try {

            $field_required = "Campo obrigatório!";

            $validating = Validator::make($request->all(), [
                'student' => 'required',
                'cost_pay' => 'required',
                'status' => 'required',
                'class' => 'required',
            ], [
                'student.required' => $field_required,
                'cost_pay.required' => $field_required,
                'status.required' => $field_required,
                'class.required' => $field_required,
            ]);

            if ($validating->fails()) {
                return redirect()->back()->withErrors($validating)->withInput();
            }

            /* $matricula = Matricula::where('aluno_id', $request->student)
                ->where('turma_id', $request->class)
                ->first();

            if ($matricula) {
                return redirect()->back()->with('error', 'Aluno já matriculado nessa turma.');
            } */

            $turma = Turma::find($request->class);

            $matriculados = Matricula::where('turma_id', $request->class)->count();

            if ($matriculados >= $turma->capacidade) {
                return redirect()->back()->with('error', 'Capacidade máxima da turma atingida.');
            }

            $store = Matricula::where('id', $id)->update([
                'aluno_id' => $request->student,
                'valor' => $request->cost_pay,
                'status' => $request->status,
                'turma_id' => $request->class,
            ]);

            if ($store) {
                return redirect()->back()->with('success', 'Matrícula actualizada');
            }

        } catch (\Exception $error) {
            return redirect()->back()->with('error', 'Houve um erro ao actualizar matrícula');
        }
    }

    public function remove(string $id)
    {
        try {
            $remove = Matricula::where('id', $id)->delete();
            if ($remove) {
                return redirect()->back()->with('success', 'Matrícula removida');
            }
        } catch (\Exception $error) {
            return redirect()->back()->with('error', 'Houve um erro ao remover Matrícula');
        }
    }

}
