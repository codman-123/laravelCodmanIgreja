<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        's_nome',
        'sobrenome',
        'email',
        'telefone',
        'bi',
        'status',
        'tipo',
        'data_nascimento',
        'sede_id',
        'nivel_acesso_id',
        'password',
    ];


    public function avaliacoes(){
        return $this->hasMany(Avaliacao::class);
    }

    public function nivelAcesso(){
        return $this->belongsTo(NivelAcesso::class);
    }
    public function sede(){
        return $this->belongsTo(Sede::class);
    }

    public function turmas(){
        return $this->hasMany(Turma::class);
    }

    public function disciplinas(){
        return $this->hasMany(Disciplina::class);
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
