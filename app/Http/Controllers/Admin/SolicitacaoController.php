<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Solicitacao;
use App\Models\Departamento;
use App\Models\Sede;
use App\Models\User;
use App\Models\NivelAcesso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use Carbon\Carbon;

class SolicitacaoController extends Controller
{
    public function index(Request $request)
    {
        $query = Solicitacao::query();

        // Filtros
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        if ($request->has('data_inicio') && !empty($request->data_inicio)) {
            $query->whereDate('created_at', '>=', $request->data_inicio);
        }

        if ($request->has('data_fim') && !empty($request->data_fim)) {
            $query->whereDate('created_at', '<=', $request->data_fim);
        }

        $solicitacoes = $query->with(['emissor', 'destinatario', 'departamento', 'sede'])->get();
        $departamentos = Departamento::where('status', 'ativo')->get();

        return view('admin.solicitacao.index', compact('solicitacoes', 'departamentos'));
    }

    public function criar(Request $request)
    {
        // Valida os dados
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'departamento_id' => 'required|exists:departamentos,id',
        ]);

        // Verifica se o usuário está associado ao departamento
        $user = Auth::user();
        $departamento = Departamento::findOrFail($validated['departamento_id']);

        if (!$user->departamentos()->where('departamento_id', $departamento->id)->exists()) {
            return redirect()->route('admin.solicitacao.index')->withErrors(['error' => 'Usuário não está associado ao departamento.']);
        }

        // Verifica se o departamento está ativo
        if ($departamento->status !== 'ativo') {
            return redirect()->route('admin.solicitacao.index')->withErrors(['error' => 'Departamento inativo.']);
        }

        // Encontra um Presidente ou Secretário na mesma sede
        $sede = Sede::findOrFail($departamento->sede_id);
        $destinatario = User::where('sede_id', $sede->id)
            ->whereIn('nivel_acesso_id', [
                NivelAcesso::where('nome', 'Presidente')->first()->id,
                NivelAcesso::where('nome', 'Secretário')->first()->id
            ])
            ->first();

        if (!$destinatario) {
            return redirect()->route('admin.solicitacao.index')->withErrors(['error' => 'Nenhum Presidente ou Secretário encontrado para a sede.']);
        }

        // Cria a solicitação
        Solicitacao::create([
            'titulo' => $validated['titulo'],
            'descricao' => $validated['descricao'],
            'status' => 'pendente',
            'emissor_id' => $user->id,
            'destinatario_id' => $destinatario->id,
            'departamento_id' => $departamento->id,
            'sede_id' => $sede->id,
        ]);

        return redirect()->route('admin.solicitacao.index')->with('solicitacao.store', true);
    }

    public function aprovar(Request $request, Solicitacao $solicitacao)
    {
        // Verifica se o usuário é Presidente ou Secretário
        $user = Auth::user();
        $niveisPermitidos = [
            NivelAcesso::where('nome', 'Presidente')->first()->id,
            NivelAcesso::where('nome', 'Secretário')->first()->id
        ];

        if (!$user->nivel_acesso_id || !in_array($user->nivel_acesso_id, $niveisPermitidos)) {
            return redirect()->route('admin.solicitacao.index')->withErrors(['error' => 'Apenas Presidente ou Secretário podem aprovar solicitações.']);
        }

        // Verifica se o usuário é o destinatário da solicitação
        if ($solicitacao->destinatario_id !== $user->id) {
            return redirect()->route('admin.solicitacao.index')->withErrors(['error' => 'Você não é o destinatário desta solicitação.']);
        }

        // Atualiza o status
        $solicitacao->update(['status' => 'aceite']);

        return redirect()->route('admin.solicitacao.index')->with('solicitacao.aprovar', true);
    }

    public function rejeitar(Request $request, Solicitacao $solicitacao)
    {
        // Verifica se o usuário é Presidente ou Secretário
        $user = Auth::user();
        $niveisPermitidos = [
            NivelAcesso::where('nome', 'Presidente')->first()->id,
            NivelAcesso::where('nome', 'Secretário')->first()->id
        ];

        if (!$user->nivel_acesso_id || !in_array($user->nivel_acesso_id, $niveisPermitidos)) {
            return redirect()->route('admin.solicitacao.index')->withErrors(['error' => 'Apenas Presidente ou Secretário podem rejeitar solicitações.']);
        }

        // Verifica se o usuário é o destinatário da solicitação
        if ($solicitacao->destinatario_id !== $user->id) {
            return redirect()->route('admin.solicitacao.index')->withErrors(['error' => 'Você não é o destinatário desta solicitação.']);
        }

        // Atualiza o status
        $solicitacao->update(['status' => 'rejeitada']);

        return redirect()->route('admin.solicitacao.index')->with('solicitacao.rejeitar', true);
    }

    public function gerarPdf(Solicitacao $solicitacao)
    {
        // Verifica se o usuário é o emissor ou destinatário
        $user = Auth::user();
        if ($solicitacao->emissor_id !== $user->id && $solicitacao->destinatario_id !== $user->id) {
            return redirect()->route('admin.solicitacao.index')->withErrors(['error' => 'Acesso negado.']);
        }

        // Verifica se a solicitação foi aprovada
        if ($solicitacao->status !== 'aceite') {
            return redirect()->route('admin.solicitacao.index')->withErrors(['error' => 'Apenas solicitações aprovadas podem gerar PDF.']);
        }

        // Carrega os dados relacionados
        $solicitacao->load('emissor', 'destinatario', 'departamento', 'sede');

        // Prepara os dados para o relatório
        $data = [
            'solicitacaoId' => $solicitacao->id,
            'dataAtual' => Carbon::now()->format('d/m/Y'),
            'titulo' => $solicitacao->titulo,
            'descricao' => $solicitacao->descricao,
            'departamento' => $solicitacao->departamento->nome,
            'sede' => $solicitacao->sede->nome,
            'emissor' => $solicitacao->emissor->name,
            'destinatario' => $solicitacao->destinatario->name,
            'status' => ucfirst($solicitacao->status),
            'dataCriacao' => Carbon::parse($solicitacao->created_at)->format('d/m/Y H:i'),
            'dataAprovacao' => $solicitacao->updated_at ? Carbon::parse($solicitacao->updated_at)->format('d/m/Y H:i') : 'N/A',
        ];

        // Cria o HTML para o PDF
        $html = view('pdf.solicitacao_relatorio', $data)->render();

        // Configura o mPDF
        $mpdf = new Mpdf([
            'margin_top' => 20,
            'margin_bottom' => 20,
            'margin_left' => 15,
            'margin_right' => 15,
        ]);

        // Adiciona o conteúdo HTML
        $mpdf->WriteHTML($html);

        // Gera o PDF e faz o download
        return response()->streamDownload(function () use ($mpdf) {
            $mpdf->Output();
        }, 'relatorio_solicitacao_' . $solicitacao->id . '.pdf');
    }
}
