<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Solicitacao extends Model
{
    protected $fillable = [
        "titulo",
        "descricao",
        "destinatario_id",
        "emissor_id",
        "status",
        "sede_id",
    ];

    protected $table = "solicitacoes";
    public function emissor(){
        return $this->BelongsTo(User::class,'emissor_id');
    }

    
    public function sede(){
        return $this->BelongsTo(Sede::class,'sede_id');
    }

    
    public function destinatario(){
        return $this->BelongsTo(User::class,'destinatario_id');
    }

}
