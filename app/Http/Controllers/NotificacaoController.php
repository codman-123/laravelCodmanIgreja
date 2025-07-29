<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notificacao;

class NotificacaoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $notificacoes = $user->notificacoes()->orderBy('created_at', 'desc')->paginate(10);
        
        return view('notificacoes.index', compact('notificacoes'));
    }

    public function getNotificacoes()
    {
        $user = Auth::user();
        $notificacoes = $user->notificacoesNaoLidas()->orderBy('created_at', 'desc')->take(5)->get();
        
        return response()->json([
            'notificacoes' => $notificacoes,
            'count' => $user->notificacoesNaoLidas()->count()
        ]);
    }

    public function marcarComoLida($id)
    {
        $user = Auth::user();
        $notificacao = $user->notificacoes()->findOrFail($id);
        $notificacao->marcarComoLida();
        
        return response()->json(['success' => true]);
    }

    public function marcarTodasComoLidas()
    {
        $user = Auth::user();
        $user->notificacoesNaoLidas()->update(['lida' => true]);
        
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $notificacao = $user->notificacoes()->findOrFail($id);
        $notificacao->delete();
        
        return response()->json(['success' => true]);
    }
}
