<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TipoAvaliacao extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'nome',
        'descricao',
    ];
    protected $table = "tipo_avaliacoes";

    public function avaliacoes()
    {
        return $this->hasMany(Avaliacao::class);
    }
}
