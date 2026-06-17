<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'tipo',
        'cpf',
        'cnpj',
        'telefone',
        'cidade',
        'descricao',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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

    public function necessidades()
    {
        return $this->hasMany(Necessidade::class, 'usuario_id');
    }

    public function doacoes()
    {
        return $this->hasMany(Doacao::class, 'usuario_id');
    }

    public function bloqueiosCriados()
    {
        return $this->hasMany(Bloqueio::class, 'ong_id');
    }

    public function bloqueiosRecebidos()
    {
        return $this->hasMany(Bloqueio::class, 'doador_id');
    }

    public function ehOng(): bool
    {
        return $this->tipo === 'ong';
    }

    public function ehDoador(): bool
    {
        return $this->tipo === 'doador';
    }

    public function documento(): ?string
    {
        return $this->ehOng() ? $this->cnpj : $this->cpf;
    }
}
