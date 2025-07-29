<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    protected $fillable = [
        "nome",
        "user_id", //responsável
        "sede_id",
        "status",
    ];

    public function membros() {
        return $this->belongsToMany(User::class, 'departamento_user');
    }

    public function lider() {
        return $this->belongsTo(User::class,"user_id");
    }

    public function sede() {
        return $this->belongsTo(Sede::class);
    }


}
