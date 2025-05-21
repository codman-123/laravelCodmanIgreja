<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Documento extends Model
{

    use SoftDeletes;

    protected $guarded = [];

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }


    public function disciplina()
    {
        return $this->belongsTo(Disciplina::class);
    }
}
