<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NivelAcesso;
use App\Models\Professor;
use App\Models\Sede;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ProfessorController extends Controller
{
    public function index(Request $request)
    {
        $niveleis = NivelAcesso::all();
        $sedes = Sede::all();
        $search = $request->input('search');
        $searchType = $request->input('searchType', 'name');
        $query = Professor::query();
        if ($search) {
            if ($searchType === 'id') {
                $query->where('id', $search);
            } else {
                $query->where('nome', 'like', "%{$search}%");
            }
        }
        $professores = $query->paginate(10);
        return view('admin.menu.usuario.professor', compact('niveleis', 'sedes', 'professores'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nome' => 'required|string|max:255',
                'sobrenome' => 'required|string|max:255',
                'email' => 'required|email|unique:professors,email',
                'bi' => 'required|string|max:20|unique:professors,bi',
                'telefone' => 'required|string|unique:professors,telefone',
                'password' => 'required|string|min:8|max:26',
                'data_nascimento' => 'required|date',
                'tipo' => 'required|string|max:50',
                'sede_id' => 'required|exists:sedes,id',
                'nivel_acesso_id' => 'required|exists:niveis_acesso,id',
                'status' => 'required|in:0,1',
            ]);

            Professor::create([
                'nome' => $request->nome,
                'sobrenome' => $request->sobrenome,
                'email' => $request->email,
                'bi' => $request->bi,
                'telefone' => $request->telefone,
                'password' => Hash::make($request->password),
                'data_nascimento' => $request->data_nascimento,
                'tipo' => $request->tipo,
                'sede_id' => $request->sede_id,
                'nivel_acesso_id' => $request->nivel_acesso_id,
                'status' => $request->status,
            ]);

            return redirect()->route('admin.menu.professor.index')->with('success', 'Professor cadastrado com sucesso!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Erro ao cadastrar professor: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            Log::info('Update request received for professor ID: ' . $id, $request->all());

            $professor = Professor::findOrFail($id);

            $request->validate([
                'nome' => 'required|string|max:255',
                'sobrenome' => 'required|string|max:255',
                'email' => 'required|email|unique:professors,email,' . $professor->id,
                'bi' => 'required|string|max:20|unique:professors,bi,' . $professor->id,
                'telefone' => 'required|string|unique:professors,telefone,' . $professor->id,
                'password' => 'nullable|string|min:8|max:26',
                'data_nascimento' => 'required|date',
                'tipo' => 'required|string|max:50',
                'sede_id' => 'required|exists:sedes,id',
                'nivel_acesso_id' => 'required|exists:niveis_acesso,id',
                'status' => 'required|in:0,1',
            ]);

            $professor->update([
                'nome' => $request->nome,
                'sobrenome' => $request->sobrenome,
                'email' => $request->email,
                'bi' => $request->bi,
                'telefone' => $request->telefone,
                'password' => $request->password ? Hash::make($request->password) : $professor->password,
                'data_nascimento' => $request->data_nascimento,
                'tipo' => $request->tipo,
                'sede_id' => $request->sede_id,
                'nivel_acesso_id' => $request->nivel_acesso_id,
                'status' => $request->status,
            ]);

            Log::info('Professor updated successfully: ' . $id);

            return redirect()->route('admin.menu.professor.index')->with('success', 'Professor atualizado com sucesso!');
        } catch (\Exception $e) {
            Log::error('Error updating professor ID: ' . $id, ['error' => $e->getMessage()]);
            return back()->withInput()->with('error', 'Erro ao atualizar professor: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        Log::info('Attempting to delete professor with ID: ' . $id);
        try {
            $professor = Professor::findOrFail($id);
            Log::info('Professor found: ' . $professor->nome);
            $professor->delete();
            Log::info('Professor deleted: ' . $id);

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Professor excluído com sucesso!',
                    'id' => $id,
                ]);
            }

            return redirect()->route('admin.menu.professor.index')
                ->with('success', 'Professor excluído com sucesso!');
        } catch (\Exception $e) {
            Log::error('Error deleting professor ID: ' . $id, ['error' => $e->getMessage()]);
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao excluir professor: ' . $e->getMessage(),
                ], 500);
            }
            return back()->withInput()->with('error', 'Erro ao excluir professor: ' . $e->getMessage());
        }
    }

}
