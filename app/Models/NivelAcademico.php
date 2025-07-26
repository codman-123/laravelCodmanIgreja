<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NivelAcademico extends Model
{
    protected $table ="nivel_academicos";
    protected $fillable = ['nome'];

    public function usuarios()
{
    return $this->hasMany(User::class);
}

}
