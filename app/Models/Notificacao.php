<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notificacao extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'titulo',
        'mensagem',
        'tipo',
        'icone',
        'lida',
        'link',
        'dados_extras'
    ];

    protected $casts = [
        'lida' => 'boolean',
        'dados_extras' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Método para marcar como lida
    public function marcarComoLida()
    {
        $this->update(['lida' => true]);
    }

    // Método para marcar como não lida
    public function marcarComoNaoLida()
    {
        $this->update(['lida' => false]);
    }

    // Scope para notificações não lidas
    public function scopeNaoLidas($query)
    {
        return $query->where('lida', false);
    }

    // Scope para notificações lidas
    public function scopeLidas($query)
    {
        return $query->where('lida', true);
    }

    // Método estático para criar notificação de atividade
    public static function criarNotificacaoAtividade($user, $actividade)
    {
        return self::create([
            'user_id' => $user->id,
            'titulo' => 'Nova Atividade',
            'mensagem' => "Nova atividade '{$actividade->nome}' programada para " . \Carbon\Carbon::parse($actividade->data_inicio)->format('d/m/Y H:i'),
            'tipo' => 'info',
            'icone' => 'fas fa-calendar',
            'link' => route('aluno.actividades'),
            'dados_extras' => [
                'actividade_id' => $actividade->id,
                'data_inicio' => $actividade->data_inicio,
                'local' => $actividade->local
            ]
        ]);
    }
}
