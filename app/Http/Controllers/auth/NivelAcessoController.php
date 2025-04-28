<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\NivelAcesso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NivelAcessoController extends Controller
{
    public function index()
    {
        $niveis = NivelAcesso::paginate(10);
        return view('admin.menu.nivel.index', compact('niveis'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nome' => 'string|max:255',
            ]);

            NivelAcesso::create($validated);
            return to_route('admin.acesso.index')->with('success', 'Nível de Acesso criado com sucesso');
        } catch (\Throwable $th) {
            Log::error('Error creating NivelAcesso: ' . $th->getMessage());
            return to_route('admin.acesso.index')->with('error', 'Nível de Acesso não criado: ' . $th->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            Log::info('Delete method called with ID: ' . $id);
            $nivel = NivelAcesso::findOrFail($id);
            $nivel->delete();
            return to_route('admin.acesso.index')->with('success', 'Nível de Acesso eliminado com sucesso');
        } catch (\Throwable $th) {
            Log::error('Error deleting NivelAcesso: ' . $th->getMessage());
            return to_route('admin.acesso.index')->with('error', 'Nível de Acesso não eliminado: ' . $th->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            Log::info('Update method called with ID: ' . $id);
            $nivel = NivelAcesso::findOrFail($id);

            $validated = $request->validate([
                'nome' => 'string|max:255',
            ]);

            $nivel->update($validated);
            return to_route('admin.acesso.index')->with('success', 'Nível de Acesso atualizado com sucesso');
        } catch (\Throwable $th) {
            Log::error('Error updating NivelAcesso: ' . $th->getMessage());
            return to_route('admin.acesso.index')->with('error', 'Nível de Acesso não atualizado: ' . $th->getMessage());
        }
    }
}
