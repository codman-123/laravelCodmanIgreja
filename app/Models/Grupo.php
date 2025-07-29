<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $fillable = [
        "nome",
        "user_id", //responsável
        "sede_id",
        "status",
    ];

    public function membros() {
        return $this->belongsToMany(User::class, 'grupo_user');
    }

    public function lider() {
        return $this->belongsTo(User::class,"user_id");
    }

    public function sede() {
        return $this->belongsTo(Sede::class);
    }


}
