<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Municipio extends Model
{
    
    public function provincia(){
        return $this->belongsTo(Provincia::class);
    }
}
