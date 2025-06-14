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
        'sobrenome',
        'email',
        'telefone',
        'municipio_id',
        'genero',
        'bi',
        'status',
        'data_nascimento',
        'sede_id',
        'nivel_acesso_id',
        'password',
        'foto_perfil',
        'status',
    ];


    public function avaliacoes(){
        return $this->hasMany(Avaliacao::class);
    }

    public function nivel_acesso()
    {
        return $this->belongsTo(NivelAcesso::class, 'nivel_acesso_id');
    }
    public function sede(){
        return $this->belongsTo(Sede::class);
    }

    public function turmas()
    {
        return $this->hasMany(Turma::class, 'professor_id');
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }
    public function actividades()
    {
        return $this->hasMany(Actividade::class);
    }
    public function frequencias()
    {
        return $this->hasMany(Frequencia::class);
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
            'nascimento' => 'date',
        ];
    }
}
