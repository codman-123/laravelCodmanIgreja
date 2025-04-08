<?php

namespace App\Models;

<<<<<<< HEAD
use Illuminate\Database\Eloquent\Factories\HasFactory;
=======
>>>>>>> f3750ab75920701c5cf5070b6e158b008b67a747
use Illuminate\Database\Eloquent\Model;

class NivelAcesso extends Model
{
<<<<<<< HEAD
    use HasFactory;

    protected $fillable = ['nome'];
=======
    protected $table ="niveis_acesso";
    protected $fillable= [
        "nome",
    ];

    public function user(){
        return $this->hasMany(User::class);
    }
>>>>>>> f3750ab75920701c5cf5070b6e158b008b67a747
}
