<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Aluno extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;


    /*  protected $fillable = [
         'nome',
         'email',
         'telefone',
         'bi',
         'status',
         'tipo',
         'data_nascimento',
         'sede_id',
         'nivel_acesso_id',
         'password',
     ]; */

    protected $guarded = [];


    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }


    public function avaliacoes()
    {
        return $this->hasMany(Avaliacao::class);
    }

    public function matricula()
    {
        return $this->hasOne(Matricula::class);
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
