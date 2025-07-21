<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Nota extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'valor',
    ];

    public function avaliacoes()
    {
        return $this->hasMany(Avaliacao::class);
    }
}
