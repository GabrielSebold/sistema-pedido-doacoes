<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doacao extends Model
{
    protected $table = 'doacoes';

    protected $fillable = [
        'necessidade_id',
        'usuario_id',
        'quantidade',
        'status',
        'mensagem',
        'foto_recebimento',
        'recebida_em',
        'cancelada_em',
    ];

    protected function casts(): array
    {
        return [
            'recebida_em' => 'datetime',
            'cancelada_em' => 'datetime',
        ];
    }

    public function necessidade()
    {
        return $this->belongsTo(Necessidade::class, 'necessidade_id');
    }

    public function doador()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
