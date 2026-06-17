<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bloqueio extends Model
{
    protected $fillable = [
        'ong_id',
        'doador_id',
        'demanda_titulo',
        'quantidade',
        'motivo',
    ];

    public function ong()
    {
        return $this->belongsTo(User::class, 'ong_id');
    }

    public function doador()
    {
        return $this->belongsTo(User::class, 'doador_id');
    }
}
